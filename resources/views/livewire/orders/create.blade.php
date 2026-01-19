<?php

use App\Models\Order;
use Livewire\Volt\Component;

new class extends Component {
    public $type = '';
    public $quantity = 1;
    public $date = '';
    public $time = '';
    public $payment = '';

    public $prices = [
        'табурет' => 500,
        'стул' => 1500,
        'кресло' => 3000,
        'диван' => 10000,
    ];

    public function getTotalProperty()
    {
        if ($this->type && isset($this->prices[$this->type]) && $this->quantity) {
            return $this->prices[$this->type] * $this->quantity;
        }
        return 0;
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function incrementQuantity()
    {
        if ($this->quantity < 10) {
            $this->quantity++;
        }
    }

    public function save()
    {
        $validated = $this->validate([
            'type' => 'required|in:табурет,стул,кресло,диван',
            'quantity' => 'required|integer|min:1|max:10',
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => 'required',
            'payment' => 'required|in:наличными,банковская карта,безналичный расчет',
            ], [
            'date.after_or_equal' => 'Дата не может быть в прошлом',
            'date.date' => 'Неверный формат даты',
        ]);

        $order = Order::create([
            'type' => $validated['type'],
            'quantity' => $validated['quantity'], 
            'date' => $validated['date'],
            'time' => $validated['time'],
            'payment' => $validated['payment'],
            'address' => 'Не требуется',
            'user_id' => auth()->id(),
            'status_id' => 1,
        ]);

        $this->reset();
        
        $totalCost = $this->prices[$validated['type']] * $validated['quantity'];
        $formattedTotal = number_format($totalCost, 0, '', ' ');
        
        session()->flash('success', 
            "Ваша заявка принята! Вы выбрали ремонт {$validated['type']} " .
            "в количестве {$validated['quantity']} " .
            "на общую сумму {$formattedTotal} рублей."
        );
        
        $this->redirect(route('orders.index'));
    }

    public function mount()
    {
        $this->date = date('Y-m-d');
        $this->time = '09:00';
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Создать заявку на ремонт мебели
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form wire:submit="save" class="space-y-6">
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Тип мебели
                            </label>
                            <select id="type" wire:model="type" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                <option value="">Выберите тип мебели</option>
                                <option value="табурет">Табурет (500 ₽/шт)</option>
                                <option value="стул">Стул (1 500 ₽/шт)</option>
                                <option value="кресло">Кресло (3 000 ₽/шт)</option>
                                <option value="диван">Диван (10 000 ₽/шт)</option>
                            </select>
                            @error('type') 
                                <span class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</span> 
                            @enderror
                        </div>

                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Количество единиц (от 1 до 10)
                            </label>
                            <div class="mt-1 flex items-center space-x-4">
                                <button type="button" 
                                    wire:click="decrementQuantity"
                                    class="h-10 w-10 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 dark:border-gray-600 dark:hover:bg-gray-700"
                                    {{ $quantity <= 1 ? 'disabled' : '' }}>
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                    </svg>
                                </button>
                                
                                <input type="number" id="quantity" wire:model="quantity" min="1" max="10"
                                    class="block w-20 text-center rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                
                                <button type="button" 
                                    wire:click="incrementQuantity"
                                    class="h-10 w-10 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 dark:border-gray-600 dark:hover:bg-gray-700"
                                    {{ $quantity >= 10 ? 'disabled' : '' }}>
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>
                            @error('quantity') 
                                <span class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</span> 
                            @enderror
                        </div>

                        <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900">
                            <div class="grid grid-cols-2 gap-2 text-sm">
                                <div class="text-gray-600 dark:text-gray-400">Тип мебели:</div>
                                <div class="font-medium">
                                    @if($type)
                                        {{ ucfirst($type) }}
                                        ({{ number_format($prices[$type] ?? 0, 0, '', ' ') }} ₽/шт)
                                    @else
                                        —
                                    @endif
                                </div>
                                
                                <div class="text-gray-600 dark:text-gray-400">Количество:</div>
                                <div class="font-medium">{{ $quantity }} шт.</div>
                                
                                <div class="text-gray-600 dark:text-gray-400">Стоимость за единицу:</div>
                                <div class="font-medium">
                                    @if($type && isset($prices[$type]))
                                        {{ number_format($prices[$type], 0, '', ' ') }} ₽
                                    @else
                                        0 ₽
                                    @endif
                                </div>
                                
                                <div class="text-lg font-semibold text-gray-800 dark:text-gray-200">Общая стоимость:</div>
                                <div class="text-lg font-bold text-indigo-600 dark:text-indigo-400">
                                    {{ number_format($this->total, 0, '', ' ') }} ₽
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Желаемая дата ремонта
                                </label>
                                <input type="date" id="date" wire:model="date" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                @error('date') 
                                    <span class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</span> 
                                @enderror
                            </div>

                            <div>
                                <label for="time" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Желаемое время
                                </label>
                                <input type="time" id="time" wire:model="time" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                @error('time') 
                                    <span class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</span> 
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="payment" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Способ оплаты
                            </label>
                            <select id="payment" wire:model="payment" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                                <option value="">Выберите способ оплаты</option>
                                <option value="наличными">Наличными</option>
                                <option value="банковская карта">Банковская карта</option>
                                <option value="безналичный расчет">Безналичный расчет</option>
                            </select>
                            @error('payment') 
                                <span class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</span> 
                            @enderror
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <button type="submit" 
                                class="px-6 py-3 bg-indigo-600 text-white font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors dark:bg-indigo-500 dark:hover:bg-indigo-600">
                                Подать заявку
                            </button>
                            <a href="{{ route('orders.index') }}" 
                                class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400 transition-colors dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 text-center">
                                Отмена
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>