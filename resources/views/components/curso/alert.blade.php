@if (session('success'))
    <div id="alert" class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div id="alert" class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<script>
    setTimeout(() => {
        const alert = document.getElementById('alert');
        if (alert) {
            alert.remove();
        }
    }, 6000);
</script>
