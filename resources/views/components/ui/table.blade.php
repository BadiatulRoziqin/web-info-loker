@props([
    'headers' => [],
    'striped' => true,
    'hoverable' => true,
])

<div {{ $attributes->merge(['class' => 'overflow-x-auto bg-white rounded-xl shadow-sm border border-gov-blue-100']) }}>
    <table class="w-full divide-y divide-gray-200">
        @if(!empty($headers))
            <thead class="bg-gradient-to-r from-gov-blue-50 to-gov-blue-100">
                <tr>
                    @foreach($headers as $header)
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gov-blue-900 uppercase tracking-wider">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif
        
        <tbody class="bg-white divide-y divide-gray-200">
            {{ $slot }}
        </tbody>
    </table>
</div>

{{-- Optional table row component for consistency --}}
@php
if (!function_exists('tableRowClass')) {
    function tableRowClass($striped = true, $hoverable = true, $isOdd = false) {
        $classes = [];
        if ($striped && $isOdd) {
            $classes[] = 'bg-gray-50';
        }
        if ($hoverable) {
            $classes[] = 'hover:bg-gov-blue-50 transition-colors duration-200';
        }
        return implode(' ', $classes);
    }
}
@endphp
