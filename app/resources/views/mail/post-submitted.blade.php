<x-mail::message>
# Publicación por revisar

**{{ $post->shop->name }}** mandó una publicación para el muro:

<x-mail::panel>
{{ $post->body }}
</x-mail::panel>

<x-mail::button :url="url('/admin/posts')">
Revisar en el admin
</x-mail::button>
</x-mail::message>
