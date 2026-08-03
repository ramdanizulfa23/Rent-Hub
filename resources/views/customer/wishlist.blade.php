@extends('layouts.app', ['title' => 'Rak Pribadi | RentHub'])

@extends('layouts.app', ['title' => 'Rak Pribadi | RentHub'])

@section('content')
<!-- Wishlist feature removed; redirecting to cart -->
<meta http-equiv="refresh" content="0;url=/cart" />
<noscript>
    <p>Wishlist feature has been removed. <a href="/cart">Go to Cart</a></p>
</noscript>
@endsection