@props([
    'items' => [],
])

<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
        @foreach($items as $index => $item)
            <li {{ $index === 0 ? 'class=inline-flex items-center' : '' }}>
                @if($index > 0)
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                        </svg>
                @endif
                
                @if(isset($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}" class="inline-flex items-center text-sm font-medium text-gov-blue-600 hover:text-gov-blue-800 transition-colors duration-200">
                        @if($index === 0 && isset($item['icon']))
                            {!! $item['icon'] !!}
                        @endif
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="{{ $loop->last ? 'ms-1 text-sm font-medium text-gray-500 md:ms-2' : 'inline-flex items-center text-sm font-medium text-gov-blue-600' }}">
                        @if($index === 0 && isset($item['icon']))
                            {!! $item['icon'] !!}
                        @endif
                        {{ $item['label'] }}
                    </span>
                @endif
                
                @if($index > 0)
                    </div>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
