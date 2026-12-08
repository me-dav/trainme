<?php

namespace App\Enums;

/**
 * How a multiple-choice question presents its options.
 */
enum ChoiceStyle: string
{
    /** Options listed under the prompt (e.g. TOEFL Structure: complete the sentence). */
    case Standard = 'standard';

    /** Options are `[[marked]]` parts of the prompt; pick the wrong one (TOEFL Written Expression). */
    case Error = 'error';

    /**
     * Matches one `[[...]]` option marker in an error-style prompt.
     */
    public const MARKER = '/\[\[(.+?)\]\]/u';

    public function label(): string
    {
        return match ($this) {
            self::Standard => 'Pilihan ganda',
            self::Error => 'Cari yang salah',
        };
    }
}
