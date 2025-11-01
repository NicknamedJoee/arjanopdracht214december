@extends('layout')
@section('title','Overzicht Allergenen')
@section('content')
<h2>Overzicht Allergenen</h2>
<table><tbody>
<tr><td>
“In dit product zitten geen stoffen die een allergische reactie kunnen veroorzaken”
</td></tr>
</tbody></table>
<script>
setTimeout(()=>{ window.location.href = "{{ route('magazijn.index') }}"; }, 4000);
</script>
@endsection