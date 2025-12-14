<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Shopping Cart
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if ($cart && count($cart->courses) > 0)
                @foreach ($cart->courses as $course)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg my-4">
                        <div class="p-6 text-gray-900">
                            <div class="d-flex  justify-content-between align-items-center">
                                <h6>
                                    {{ $course->title }}
                                    <small>({{ $course->price }})</small>
                                </h6>
                                <a href="{{ route('cart.remove-from-cart', $course->slug) }}"
                                    class="btn btn-danger">Remove Course</a>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg my-4">
                    <div class="p-6 text-gray-900">
                        <div class="d-flex  justify-content-between align-items-center">
                            <h6>
                                Total Amount
                                <small>({{ $cart->total() }})</small>
                            </h6>
                            <a href="" class="btn btn-success">Checkout</a>
                        </div>
                    </div>
                </div>
            @else
                <p class="text-center alert-info">No Courses add to Cart</p>
            @endif
        </div>
    </div>
</x-app-layout>
