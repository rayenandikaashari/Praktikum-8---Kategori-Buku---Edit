<nav>
    <ul>
        <a href="/home"><li>Home</li></a>
        <a href="/buku"><li>Buku</li></a>
        <a href="/mahasiswa"><li>Mahasiswa</li></a>
        <a href="/funfact"><li>Fun Fact</li></a>

        <form action="{{ route('logout') }}" method="GET" style="margin-left:auto; display:flex; align-items:center;">
    <button type="submit" class="logout-link">Logout</button>
</form>



    </ul>
</nav>
