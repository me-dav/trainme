@props(['question', 'interactive' => false, 'picked' => null, 'reveal' => false])

{{--
    Options of a choice question. Interactive: radios named `answer` (letter keys pick an option, see app.js).
    Otherwise a read-only list; with `reveal` the key is marked ✓ and a wrong pick ✗.
--}}
@php
    $key = $question->spec['answer'] ?? null;
    $picked = $picked === null || trim($picked) === '' ? null : App\Services\Grading\AnswerGrader::choiceLetter($picked);
    $inline = fn (string $text): string => Str::inlineMarkdown($text, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
@endphp

@if ($interactive)
    <fieldset data-choice-options>
        <legend class="mb-2 text-xs text-zinc-500">Pilih jawaban — atau tekan huruf A–{{ array_key_last($question->choices()) }} lalu Enter.</legend>
        <div class="space-y-2">
            @foreach ($question->choices() as $letter => $text)
                <label class="choice-option cursor-pointer has-checked:border-accent-500 has-checked:bg-accent-500/10 hover:border-zinc-600">
                    <input type="radio" name="answer" value="{{ $letter }}" required @checked(old('answer') === $letter)
                           class="peer sr-only">
                    <span class="choice-letter peer-checked:bg-accent-500 peer-checked:text-zinc-950 peer-focus-visible:ring-2 peer-focus-visible:ring-accent-400/60">{{ $letter }}</span>
                    <span>{!! $inline($text) !!}</span>
                </label>
            @endforeach
        </div>
    </fieldset>
@else
    <ul class="space-y-2">
        @foreach ($question->choices() as $letter => $text)
            @php
                $isKey = $reveal && $letter === $key;
                $isWrongPick = $reveal && $letter === $picked && $letter !== $key;
            @endphp
            <li @class([
                'choice-option',
                'border-emerald-500/60 bg-emerald-500/10' => $isKey,
                'border-red-500/60 bg-red-500/10' => $isWrongPick,
                'opacity-60' => $reveal && ! $isKey && ! $isWrongPick,
            ])>
                <span @class([
                    'choice-letter',
                    'bg-emerald-500 text-zinc-950' => $isKey,
                    'bg-red-500 text-white' => $isWrongPick,
                ])>{{ $letter }}</span>
                <span class="flex-1">{!! $inline($text) !!}</span>
                @if ($isKey)
                    <span class="text-xs font-semibold text-emerald-400">✓ {{ $letter === $picked ? 'jawabanmu' : 'jawaban benar' }}</span>
                @elseif ($isWrongPick)
                    <span class="text-xs font-semibold text-red-400">✗ jawabanmu</span>
                @endif
            </li>
        @endforeach
    </ul>
@endif
