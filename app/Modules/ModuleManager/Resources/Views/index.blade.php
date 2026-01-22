@extends('welcome')

@section('content')
<div id="module-manager-root"></div>
<script>
    window.AUTH_ENABLED = @json(config('core.auth_enabled'));
</script>
@viteReactRefresh
@vite('resources/js/components/ModuleManager/ModuleManager.jsx')
@endsection
