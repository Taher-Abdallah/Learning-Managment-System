<div>
    <li>
        <a class="menu_signin" href="{{ route('cart.index') }}">
            <span>
                <img src="{{ asset('user-assets') }}/images/cart_icon_black.png" alt="user" class="img-fluid">
            </span>
            <b>{{ $cartCount }}</b>
        </a>
    </li>
</div>