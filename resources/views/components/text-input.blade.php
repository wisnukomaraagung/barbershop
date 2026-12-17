@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-300 focus:border-steel-500 focus:ring-steel-500 rounded-md shadow-sm']) }}>
