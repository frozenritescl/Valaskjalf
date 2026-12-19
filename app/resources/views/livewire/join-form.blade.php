<section class="flex flex-col gap-[30px]">
    <x-site.page-header :title="setting('join_title', 'Súmate')" :intro="setting('join_intro')" />

    <ol class="m-0 grid list-none grid-cols-1 gap-4 p-0 md:grid-cols-3">
        @foreach (['I', 'II', 'III'] as $i => $numeral)
            <li class="flex flex-col gap-1.5 border border-body p-[18px]">
                <span class="font-fell text-[40px] leading-none text-stamp" aria-hidden="true">{{ $numeral }}</span>
                <span class="text-ink">{{ setting('join_step_'.($i + 1).'_title') }}</span>
                <span class="text-sm text-muted">{{ setting('join_step_'.($i + 1).'_text') }}</span>
            </li>
        @endforeach
    </ol>

    <div class="flex flex-wrap gap-10">
        <div class="flex min-w-0 flex-[1_1_300px] flex-col gap-2.5">
            <x-site.tag>CONTACTO</x-site.tag>
            @if (setting('contact_instagram'))
                <p class="m-0">Instagram: <a href="https://www.instagram.com/{{ ltrim(setting('contact_instagram'), '@') }}" target="_blank" rel="noopener">{{ '@'.ltrim(setting('contact_instagram'), '@') }}</a></p>
            @endif
            @if (setting('contact_facebook_label'))
                <p class="m-0">Facebook:
                    @if (setting('contact_facebook_url'))
                        <a href="{{ setting('contact_facebook_url') }}" target="_blank" rel="noopener">{{ setting('contact_facebook_label') }}</a>
                    @else
                        {{ setting('contact_facebook_label') }}
                    @endif
                </p>
            @endif
            @if (setting('contact_email'))
                <p class="m-0">Correo: <a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></p>
            @endif
        </div>

        <div class="flex min-w-0 flex-[1_1_460px] flex-col gap-2.5 bg-card p-[22px] shadow-[0_0_0_1px_var(--color-body),4px_4px_0_var(--color-drop)]">
            @if ($sent)
                <div class="flex flex-col gap-3" role="status">
                    <p class="m-0 font-fraktur text-[36px] leading-none text-ink">Recibido</p>
                    <p class="m-0">Gracias. Revisamos tu solicitud y te escribimos al correo que dejaste.</p>
                    <button type="button" wire:click="$set('sent', false)" class="btn btn-thin self-start">ENVIAR OTRA</button>
                </div>
            @else
                <form wire:submit="submit" class="flex flex-col gap-2.5" novalidate>
                    @php
                        $fields = [
                            ['contact_name', 'TU NOMBRE', 'text', 'name'],
                            ['email', 'CORREO', 'email', 'email'],
                            ['shop_name', 'NOMBRE DE LA TIENDA', 'text', 'organization'],
                        ];
                    @endphp
                    @foreach ($fields as [$name, $label, $type, $autocomplete])
                        <div class="flex flex-col gap-2">
                            <label for="f-{{ $name }}" class="field-label">{{ $label }}</label>
                            <input id="f-{{ $name }}" type="{{ $type }}" wire:model="{{ $name }}" autocomplete="{{ $autocomplete }}" class="field"
                                   @error($name) aria-invalid="true" aria-describedby="e-{{ $name }}" @enderror>
                            @error($name) <p id="e-{{ $name }}" class="field-error">{{ $message }}</p> @enderror
                        </div>
                    @endforeach

                    <div class="flex flex-col gap-2">
                        <label for="f-category" class="field-label">RUBRO</label>
                        <select id="f-category" wire:model="category" class="field" @error('category') aria-invalid="true" aria-describedby="e-category" @enderror>
                            <option value="">Elige un rubro</option>
                            @foreach ($this->categories as $name)
                                <option value="{{ $name }}">{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('category') <p id="e-category" class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="f-commune" class="field-label">COMUNA</label>
                        <input id="f-commune" type="text" wire:model="commune" class="field" @error('commune') aria-invalid="true" aria-describedby="e-commune" @enderror>
                        @error('commune') <p id="e-commune" class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="f-instagram" class="field-label">INSTAGRAM DE LA TIENDA</label>
                        <input id="f-instagram" type="text" wire:model="instagram" placeholder="@tutienda" class="field">
                        @error('instagram') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="f-message" class="field-label">CUÉNTANOS DE TU TIENDA</label>
                        <textarea id="f-message" rows="4" wire:model="message" class="field resize-y"></textarea>
                        @error('message') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label for="f-website">No llenar</label>
                        <input id="f-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
                    </div>

                    @error('form') <p class="field-error" role="alert">{{ $message }}</p> @enderror

                    <button type="submit" wire:loading.attr="disabled" class="btn btn-solid self-start disabled:opacity-60">
                        <span wire:loading.remove wire:target="submit">ENVIAR</span>
                        <span wire:loading wire:target="submit">ENVIANDO…</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
</section>
