<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Commune;
use App\Models\Shop;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

/** /comunidad: shop directory filtered by rubro and comuna, filters kept in the query string. */
#[Layout('components.layouts.site')]
class ShopDirectory extends Component
{
    #[Url(as: 'rubro', except: '')]
    public string $category = '';

    #[Url(as: 'comuna', except: '')]
    public string $commune = '';

    public function setCategory(string $slug): void
    {
        $this->category = $slug;
    }

    public function setCommune(string $slug): void
    {
        $this->commune = $slug;
    }

    /** Only categories/communes that have at least one active shop, so no filter leads nowhere. */
    #[Computed]
    public function categories()
    {
        return Category::query()->whereHas('shops', fn ($q) => $q->active())->ordered()->get();
    }

    #[Computed]
    public function communes()
    {
        return Commune::query()->whereHas('shops', fn ($q) => $q->active())->ordered()->get();
    }

    #[Computed]
    public function shops()
    {
        return Shop::query()->active()
            ->with(['category', 'commune'])
            ->when($this->category !== '', fn ($q) => $q->whereRelation('category', 'slug', $this->category))
            ->when($this->commune !== '', fn ($q) => $q->whereRelation('commune', 'slug', $this->commune))
            ->orderBy('name')
            ->get();
    }

    public function render(): View
    {
        return view('livewire.shop-directory')
            ->layoutData(['title' => setting('community_title', 'Comunidad'), 'description' => setting('community_intro')]);
    }
}
