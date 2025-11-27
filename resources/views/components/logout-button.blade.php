<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button style="background: none; border: none; padding: 0; color: #182433; font-weight: 400;" onMouseOver="this.style.color='#DE6161'" onMouseOut="this.style.color='#182433'">Logout</button>
</form>