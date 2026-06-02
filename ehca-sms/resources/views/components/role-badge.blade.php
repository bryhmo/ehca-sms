@props(['role' => ''])

@php
    $styles = match($role) {
        'super_administrator' => 'bg-purple-100 text-purple-800 border-purple-200',
        'principal'           => 'bg-blue-100 text-blue-800 border-blue-200',
        'vp_academics'        => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        'vp_administration'   => 'bg-cyan-100 text-cyan-800 border-cyan-200',
        'bursar'              => 'bg-green-100 text-green-800 border-green-200',
        'teacher'             => 'bg-orange-100 text-orange-800 border-orange-200',
        'parent'              => 'bg-pink-100 text-pink-800 border-pink-200',
        default               => 'bg-gray-100 text-gray-800 border-gray-200',
    };

    $label = match($role) {
        'super_administrator' => 'Super Admin',
        'principal'           => 'Principal',
        'vp_academics'        => 'VP Academics',
        'vp_administration'   => 'VP Administration',
        'bursar'              => 'Bursar',
        'teacher'             => 'Teacher',
        'parent'              => 'Parent',
        default               => ucfirst(str_replace('_', ' ', $role)),
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border $styles"]) }}>
    {{ $label }}
</span>
