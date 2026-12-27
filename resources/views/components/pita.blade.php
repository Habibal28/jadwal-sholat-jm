@props(['jenis' => 'perkiraan'])
<div {{ $attributes->class(['pita', "pita-$jenis"]) }}><div class="mx-auto flex max-w-290 flex-wrap items-center gap-x-4 gap-y-1">{{ $slot }}</div></div>
