{{-- Login links carry ?redirect= (AuthenticatedSessionController@create) so guests come back to this page. --}}
<a href="{{ route('login') }}?redirect={{ urlencode(request()->fullUrl()) }}"
   class="w-full py-3 px-4 border-2 border-brand text-brand rounded-xl text-sm font-bold text-center hover:bg-brand hover:text-white transition-all duration-200 active:scale-95">
    Add to Cart
</a>
<a href="{{ route('login') }}?redirect={{ urlencode(request()->fullUrl()) }}"
   class="w-full py-3 rounded-xl text-center bg-brand text-white font-bold hover:bg-brand/90 transition-all duration-200 shadow-sm hover:shadow-md active:scale-95">
    Buy Now
</a>
<a href="{{ route('login') }}?redirect={{ urlencode(request()->fullUrl()) }}"
   class="col-span-2 w-full py-3 px-4 bg-gray-100 text-gray-700 rounded-xl text-sm font-semibold text-center hover:bg-gray-200 transition">
    Log in to message the seller
</a>
