<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Администротивная панель') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl mb-8 mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-2">Забронированные туры</h2>
                    
                    <div>
                        <h2>Фильтрация по турам</h2>
                        <select name="" id="">
                            <option value="{{ route('admin.index') }}"><a href="{{ route('admin.index') }}">Все</a></option>
                            @foreach ( $tours as $tour)
                                <option value="{{ route('admin.index') }}"><a href="{{ route('admin.index', ['tour' =>$tour->id]) }}">{{ $tour->title }}</a></option>
                            @endforeach
                            
                        </select>
                        <ul>
                            <li><a href="{{ route('admin.index') }}">Все</a></li>
                            @foreach ( $tours as $tour)
                                <li><a href="{{ route('admin.index', ['tour' =>$tour->id]) }}">{{ $tour->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    
                    <div class="grid grid-cols-6 border-b-2  border-black">
                        <div>ФИО</div>
                        <div>Название тура</div>
                        <div>Количество туристов</div>
                        <div>Дата тура</div>
                        <div>Цена тура</div>
                        <div>Общая сумма</div>
                    </div>
                    @foreach ( $orders as $order )
                        <div class="grid grid-cols-6 border-b-2 border-black">
                            <div>
                                {{ $order->user->lastname }}
                                {{ $order->user->name }}
                                {{ $order->user->middlename }}
                            </div>
                            <div>{{ $order->tour->title }}</div>
                            <div>{{ $order->count }}</div>
                            <div><time datetime="">{{ $order->tour->date }}</time></div>
                            <div><time datetime="">{{ $order->tour->cost }} &#8381</time></div>
                            <div>{{ $order->tour->cost * $order->count }} &#8381</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
