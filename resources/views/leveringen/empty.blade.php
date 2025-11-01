@extends('layout')
@section('title','Levering Informatie')
@section('content')
<h2>Levering Informatie</h2>
<table><tbody>
<tr><td>
“Er is van dit product op dit moment geen voorraad aanwezig, de verwachte eerstvolgende levering is: {{ $verwacht ?? 'onbekend' }}”
</td></tr>
</tbody></table>
<script>
setTimeout(()=>{ window.location.href = "{{ route('magazijn.index') }}"; }, 4000);
</script>
@endsection