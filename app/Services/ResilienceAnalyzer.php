<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Question;
use App\Models\Test;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Интеллектуалды элемент (rule-based): психологиялық тұрақтылықты бағалау.
 *
 * Ережелер:
 *  1) Жауап 1–5 (Лайкерт). Кері сұрақта мән аударылады: v' = 6 − v
 *     (мыс. «Жиі ашуланамын» — «Толық келісемін» нашар нәтиже).
 *  2) Шкала балы, %: (орташа v' − 1) / 4 × 100.
 *  3) Тұрақтылық индексі = шкалалар балдарының орташасы (0–100).
 *  4) Деңгей: ≥ 75 → Жоғары, 50–74 → Орташа, < 50 → Төмен.
 *  5) Ескертулер (flags):
 *       – сыни сұраққа ең нашар жауап (v' = 1);
 *       – индекс алдыңғы нәтижеден 15 және одан көп балға төмендеген;
 *       – кез келген шкала < 40%.
 *  6) Әр әлсіз шкалаға (< 60%) нақты ұсыным беріледі.
 *  7) Деңгей «Төмен» немесе ескерту бар болса → психологтың назары қажет (needs_attention).
 *
 * Маңызды: бұл оқу прототипі, медициналық диагноз қоймайды — тек скрининг.
 */
class ResilienceAnalyzer
{
    public const HIGH_FROM = 75;
    public const MEDIUM_FROM = 50;
    public const DROP_LIMIT = 15;
    public const WEAK_SCALE = 60;
    public const CRITICAL_SCALE = 40;

    public const ADVICE = [
        'stress'  => 'Стресті басқару: тыныс алу жаттығулары (4–7–8 әдісі), қысқа үзілістер, жүктемені жоспарлау.',
        'emotion' => 'Эмоцияны реттеу: сезімдерді күнделікке жазу, сенімді адаммен немесе психологпен сөйлесу.',
        'fatigue' => 'Ұйқы және демалыс: ұйқы режимін сақтау (7–8 сағат), кешке экран уақытын азайту, командирмен жүктемені талқылау.',
        'focus'   => 'Зейін: тапсырмаларды кезең-кезеңмен орындау, тікелей міндеттер кезінде алаңдататын нәрселерді азайту.',
        'team'    => 'Ұжымдық қолдау: ұжымдық іс-шараларға қатысу, тәлімгермен (наставник) байланыс орнату.',
    ];

    /**
     * @param  array<int,int>  $answers  [question_id => 1..5]
     */
    public function analyze(Test $test, array $answers, ?User $user = null): array
    {
        $questions = $test->questions;
        $byScale = [];
        $flags = [];

        foreach ($questions as $q) {
            $v = (int) ($answers[$q->id] ?? 3);
            $normalized = $q->reverse ? 6 - $v : $v;
            $byScale[$q->scale][] = $normalized;
            if ($q->critical && $normalized === 1) {
                $flags[] = 'Сыни сұраққа жауап: «'.$q->text.'»';
            }
        }

        $scaleScores = [];
        foreach ($byScale as $scale => $values) {
            $avg = array_sum($values) / count($values);
            $scaleScores[$scale] = (int) round(($avg - 1) / 4 * 100);
        }

        $index = $scaleScores ? (int) round(array_sum($scaleScores) / count($scaleScores)) : 0;
        $level = $this->level($index);

        foreach ($scaleScores as $scale => $score) {
            if ($score < self::CRITICAL_SCALE) {
                $flags[] = Question::SCALES[$scale].' шкаласы өте төмен ('.$score.'%)';
            }
        }

        $previous = $user?->assessments()->latest('id')->first();
        if ($previous && $previous->resilience_index - $index >= self::DROP_LIMIT) {
            $flags[] = 'Индекс алдыңғы нәтижеден '.($previous->resilience_index - $index).' балға төмендеді';
        }

        $recommendations = [];
        foreach ($scaleScores as $scale => $score) {
            if ($score < self::WEAK_SCALE) {
                $recommendations[] = self::ADVICE[$scale];
            }
        }
        $needsAttention = $level === 'low' || ! empty($flags);
        if ($needsAttention) {
            array_unshift($recommendations, 'Әскери психологпен жеке кеңесу ұсынылады.');
        }
        if (! $recommendations) {
            $recommendations[] = 'Көрсеткіштер жақсы. Қазіргі режимді сақтаңыз.';
        }

        return [
            'resilience_index' => $index,
            'level' => $level,
            'scale_scores' => $scaleScores,
            'flags' => $flags,
            'recommendations' => $recommendations,
            'needs_attention' => $needsAttention,
        ];
    }

    public function level(int $index): string
    {
        return match (true) {
            $index >= self::HIGH_FROM => 'high',
            $index >= self::MEDIUM_FROM => 'medium',
            default => 'low',
        };
    }

    /** Жауаптарды талдап, нәтижені транзакция ішінде сақтау */
    public function store(User $user, Test $test, array $answers): Assessment
    {
        return DB::transaction(function () use ($user, $test, $answers) {
            $result = $this->analyze($test, $answers, $user);
            $assessment = $user->assessments()->create($result + ['test_id' => $test->id]);
            foreach ($test->questions as $q) {
                $assessment->answers()->create(['question_id' => $q->id, 'value' => (int) $answers[$q->id]]);
            }

            return $assessment;
        });
    }
}
