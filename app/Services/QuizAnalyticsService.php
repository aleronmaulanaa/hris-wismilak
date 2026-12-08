<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\AuthAccount;
use App\Models\JawabanPegawai;
use App\Models\Keahlian;
use App\Models\Pegawai;
use App\Models\Question;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Analitik kuis & keahlian untuk Dashboard (US-04).
 */
class QuizAnalyticsService
{
    public const MAX_SCORE = 100;

    public const SCORE_DECIMALS = 2;

    // Kolom detail_jawaban_pegawai.answer menyimpan id jawaban yang dipilih sebagai teks, mis. "5,6,8".
    public const ANSWER_SEPARATOR = ',';

    public function __construct(private HierarchyService $hierarchy) {}

    /**
     * Seluruh data dashboard untuk akun yang login: info cakupan + 5 metrik US-04.
     *
     * @return array{scope: array{label: string, total: int}, kpi: array{perfect_total: int, average_score: ?float, pegawai_total: int}, questions: list<array{id: int, question: string, correct_total: int}>, departemen: list<array{name: string, pegawai_total: int, average_score: ?float}>, keahlian: array{labels: list<string>, data: list<int>}}
     */
    public function summary(AuthAccount $account): array
    {
        $pegawai = $this->scopePegawai($account);
        $questions = Question::active()->orderBy('id')->get();
        $answerKey = $this->answerKey();
        $results = $this->results($pegawai, $questions, $answerKey);
        $scores = array_column($results, 'score');

        return [
            'scope' => [
                'label' => $this->scopeLabel($account, $pegawai),
                'total' => $pegawai->count(),
            ],
            'kpi' => [
                'perfect_total' => count(array_filter($scores, fn (float $score): bool => $score === (float) self::MAX_SCORE)),
                'average_score' => $this->average($scores),
                'pegawai_total' => $pegawai->count(),
            ],
            'questions' => $this->questionStatistic($questions, $results),
            'departemen' => $this->departemenStatistic($pegawai, $results),
            'keahlian' => $this->keahlianStatistic($pegawai),
        ];
    }

    /**
     * Cakupan data (BR-05, asumsi A3): Manager melihat bawahannya saja (tanpa dirinya),
     * pegawai biasa hanya melihat datanya sendiri.
     *
     * @return Collection<int, Pegawai>
     */
    public function scopePegawai(AuthAccount $account): Collection
    {
        $pegawaiIds = $account->isManager()
            ? $this->hierarchy->subordinateIds($account->pegawai)
            : [$account->pegawaiid];

        return Pegawai::active()->whereKey($pegawaiIds)->with('jabatan.departemen')->orderBy('id')->get();
    }

    /**
     * Kunci jawaban (BR-06): untuk setiap soal aktif, id jawaban aktif yang isanswer = 1,
     * diurutkan agar bisa dibandingkan langsung dengan jawaban pegawai yang sudah dinormalisasi.
     *
     * @return array<int, list<int>> questionid => id jawaban benar terurut
     */
    public function answerKey(): array
    {
        return Answer::active()
            ->where('isanswer', Answer::IS_ANSWER_YES)
            ->whereHas('question', fn (Builder $question) => $question->active())
            ->orderBy('id')
            ->get(['id', 'questionid'])
            ->groupBy('questionid')
            ->map(fn (Collection $answers): array => $answers->pluck('id')->all())
            ->all();
    }

    /**
     * Mengubah teks jawaban pegawai ("8, 6,5,5") menjadi himpunan id terurut ([5, 6, 8]),
     * supaya urutan pilihan, spasi, dan pilihan ganda dobel tidak memengaruhi pencocokan.
     *
     * @return list<int>
     */
    public function normalizeAnswer(string $answer): array
    {
        $ids = array_filter(
            array_map('trim', explode(self::ANSWER_SEPARATOR, $answer)),
            fn (string $id): bool => $id !== '',
        );

        $ids = array_unique(array_map('intval', $ids));
        sort($ids);

        return $ids;
    }

    /**
     * BR-06: benar hanya jika himpunan jawaban pegawai SAMA PERSIS dengan kunci;
     * kurang satu ("6,8") atau ada pilihan salah ("5,6,7") dianggap salah.
     *
     * @param  list<int>  $answerKey  id jawaban benar yang sudah terurut
     */
    public function isCorrect(string $answer, array $answerKey): bool
    {
        return $answerKey !== [] && $this->normalizeAnswer($answer) === $answerKey;
    }

    /**
     * Nilai setiap pegawai dalam cakupan (asumsi A6): benar / jumlah soal aktif × 100.
     * Soal yang tidak dijawab dihitung salah; pegawai tanpa header jawaban aktif tidak dinilai.
     *
     * @param  Collection<int, Pegawai>  $pegawai
     * @param  Collection<int, Question>  $questions  soal aktif
     * @param  array<int, list<int>>  $answerKey
     * @return array<int, array{departemen: string, score: float, correct_question_ids: list<int>}> pegawaiid => hasil
     */
    private function results(Collection $pegawai, Collection $questions, array $answerKey): array
    {
        $headers = $this->latestHeaders($pegawai->modelKeys());
        $results = [];

        foreach ($pegawai as $employee) {
            $header = $headers->get($employee->id);

            if ($header === null || $questions->isEmpty()) {
                continue;
            }

            $answers = $header->details->pluck('answer', 'questionid');
            $correctQuestionIds = $questions
                ->filter(fn (Question $question): bool => $this->isCorrect((string) ($answers[$question->id] ?? ''), $answerKey[$question->id] ?? []))
                ->modelKeys();

            $results[$employee->id] = [
                'departemen' => $employee->jabatan->departemen->name,
                'score' => count($correctQuestionIds) / $questions->count() * self::MAX_SCORE,
                'correct_question_ids' => $correctQuestionIds,
            ];
        }

        return $results;
    }

    /**
     * Header jawaban aktif per pegawai beserta detailnya. Jika satu pegawai punya lebih dari
     * satu header aktif, keyBy() menyimpan yang terakhir, yaitu id terbesar (jawaban terbaru).
     *
     * @param  list<int>  $pegawaiIds
     * @return Collection<int, JawabanPegawai>
     */
    private function latestHeaders(array $pegawaiIds): Collection
    {
        return JawabanPegawai::active()
            ->whereIn('pegawaiid', $pegawaiIds)
            ->with('details')
            ->orderBy('id')
            ->get()
            ->keyBy('pegawaiid');
    }

    /**
     * Metrik (3): teks setiap soal aktif + jumlah pegawai yang menjawab benar.
     *
     * @param  Collection<int, Question>  $questions
     * @param  array<int, array{departemen: string, score: float, correct_question_ids: list<int>}>  $results
     * @return list<array{id: int, question: string, correct_total: int}>
     */
    private function questionStatistic(Collection $questions, array $results): array
    {
        $correctQuestionIds = array_merge([], ...array_column($results, 'correct_question_ids'));
        $correctTotals = array_count_values($correctQuestionIds);

        return $questions->map(fn (Question $question): array => [
            'id' => $question->id,
            'question' => $question->question,
            'correct_total' => $correctTotals[$question->id] ?? 0,
        ])->all();
    }

    /**
     * Metrik (4): rata-rata nilai per departemen, hanya dari pegawai yang punya jawaban.
     * Urutan mengikuti id departemen; departemen dalam cakupan tanpa jawaban tetap tampil.
     *
     * @param  Collection<int, Pegawai>  $pegawai
     * @param  array<int, array{departemen: string, score: float, correct_question_ids: list<int>}>  $results
     * @return list<array{name: string, pegawai_total: int, average_score: ?float}>
     */
    private function departemenStatistic(Collection $pegawai, array $results): array
    {
        return $pegawai
            ->sortBy(fn (Pegawai $employee): int => $employee->jabatan->departemenid)
            ->groupBy(fn (Pegawai $employee): string => $employee->jabatan->departemen->name)
            ->map(fn (Collection $members, string $name): array => [
                'name' => $name,
                'pegawai_total' => $members->count(),
                'average_score' => $this->average(
                    array_column(array_intersect_key($results, array_flip($members->modelKeys())), 'score'),
                ),
            ])
            ->values()
            ->all();
    }

    /**
     * Metrik (5): untuk setiap keahlian aktif, jumlah pegawai unik dalam cakupan yang memilikinya.
     *
     * @param  Collection<int, Pegawai>  $pegawai
     * @return array{labels: list<string>, data: list<int>}
     */
    private function keahlianStatistic(Collection $pegawai): array
    {
        $keahlianNames = Keahlian::activeNamesById();

        // array_unique per pegawai agar id dobel di kolom keahlian tidak menghitung orang yang sama dua kali.
        $ownedIds = $pegawai->flatMap(fn (Pegawai $employee): array => array_unique($employee->keahlianIds()))->all();
        $totals = array_count_values($ownedIds);

        return [
            'labels' => array_values($keahlianNames),
            'data' => array_map(fn (int $id): int => $totals[$id] ?? 0, array_keys($keahlianNames)),
        ];
    }

    /**
     * @param  list<float>  $scores
     */
    private function average(array $scores): ?float
    {
        if ($scores === []) {
            return null;
        }

        return round(array_sum($scores) / count($scores), self::SCORE_DECIMALS);
    }

    /**
     * Teks cakupan di judul dashboard, mis. "11 bawahan - Departemen HR".
     *
     * @param  Collection<int, Pegawai>  $pegawai
     */
    private function scopeLabel(AuthAccount $account, Collection $pegawai): string
    {
        $account->loadMissing('pegawai.jabatan.departemen');
        $departemen = $account->pegawai->jabatan->departemen->name;

        if ($account->isManager()) {
            return "{$pegawai->count()} bawahan - Departemen {$departemen}";
        }

        return "Data pribadi - {$account->pegawai->name} (Departemen {$departemen})";
    }
}
