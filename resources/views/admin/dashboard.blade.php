<x-layouts.app title ="Admin Dashboard">
    <h1>Hello Admin!</h1>
    <form method="POST" action="/logout">
        @csrf
        <button>Logout</button>
    </form>
</x-layouts.app>
