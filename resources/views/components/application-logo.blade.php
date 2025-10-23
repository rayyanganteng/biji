@props(['type' => 'text', 'attributes'])

@if($type === 'image')
    <img src="{{ asset('images/ganesha.png') }}" alt="Logo Sekolah" {{ $attributes }}>
@else
    <span {{ $attributes->merge(['class' => 'font-bold text-lg md:text-xl lg:text-2xl whitespace-nowrap']) }}>
        SMK GANESHA TAMA BOYOLALI
    </span>
@endif