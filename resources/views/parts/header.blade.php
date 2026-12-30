<header class="adminHeader">
  @auth   
    <p>管理者</p>

    <form method="POST" action="{{route('logout')}}">
        @csrf

        <button type="submit" class="btn-logout">
                ログアウト
        </button>
    </form>
 @endauth
</header>