<?php

namespace App\Models;

use App\Enums\ChoiceStyle;
use App\Enums\QuestionType;
use App\Enums\Tier;
use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'module_id', 'key', 'tier', 'type', 'objective', 'position', 'prompt', 'context',
    'spec', 'explanation', 'solution', 'source_url', 'content_hash',
])]
class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tier' => Tier::class,
            'type' => QuestionType::class,
            'spec' => 'array',
            'position' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Module, $this>
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * Answers shown to the learner as the reference solution.
     *
     * @return list<string>
     */
    public function acceptedAnswers(): array
    {
        return array_values($this->spec['answers'] ?? []);
    }

    /**
     * @return list<array{id: string, label: string, patterns: list<string>, required: bool, forbid: bool}>
     */
    public function checklist(): array
    {
        return array_values($this->spec['checklist'] ?? []);
    }

    public function choiceStyle(): ?ChoiceStyle
    {
        return $this->type === QuestionType::Choice
            ? ChoiceStyle::tryFrom((string) ($this->spec['style'] ?? '')) ?? ChoiceStyle::Standard
            : null;
    }

    /**
     * Options of a choice question keyed by letter (`A` => '...').
     *
     * @return array<string, string>
     */
    public function choices(): array
    {
        $choices = array_values($this->spec['choices'] ?? []);

        return $choices === [] ? [] : array_combine(array_slice(range('A', 'Z'), 0, count($choices)), $choices);
    }

    /**
     * The key of a choice question as `B. text`, or a picked letter in the same form.
     */
    public function choiceLabel(?string $letter = null): string
    {
        $letter ??= (string) ($this->spec['answer'] ?? '');
        $text = $this->choices()[$letter] ?? null;

        return $text === null ? $letter : "{$letter}. {$text}";
    }

    public function typeLabel(): string
    {
        return $this->choiceStyle()?->label() ?? $this->type->label();
    }
}
