<x-mail::message>
# Nueva solicitud de tienda

**{{ $application->shop_name }}** quiere sumarse a la comunidad.

<x-mail::table>
| | |
|:--|:--|
| Nombre | {{ $application->contact_name }} |
| Correo | {{ $application->email }} |
| Rubro | {{ $application->category }} |
| Comuna | {{ $application->commune }} |
| Instagram | {{ $application->instagram ?: '—' }} |
</x-mail::table>

@if ($application->message)
{{ $application->message }}
@endif

<x-mail::button :url="url('/admin')">
Ver en el admin
</x-mail::button>

Puedes responder este correo para escribirle directamente.
</x-mail::message>
