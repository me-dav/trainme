@props(['question'])

@inject('markdown', 'App\Support\MarkdownRenderer')

@use('App\Enums\ChoiceStyle')

@if ($question->choiceStyle() === ChoiceStyle::Error)
    <p class="mb-3 text-xs text-zinc-500">Pilih bagian bergaris bawah yang <strong class="text-zinc-300">salah</strong>.</p>
    <div class="prose-dojo text-[17px] leading-loose">
        {!! $markdown->markedSentence($question->prompt) !!}
    </div>
@else
    <div class="prose-dojo text-[15px]">
        {!! $markdown->fragment($question->prompt) !!}
    </div>
@endif

@if ($question->context)
    <pre class="terminal mt-4 whitespace-pre">{{ $question->context }}</pre>
@endif
