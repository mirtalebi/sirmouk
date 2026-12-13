<?php

namespace App\Livewire\Products;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\RecipeItem;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductEdit extends Component
{
    use WithFileUploads;

    public $id;
    public $name;
    public $description;
    public $price;
    public $category;
    public $tax;
    public $product;
    public $packaging_amount;
    public $image;
    public $is_available;
    public $materials = [];

    public function mount($id)
    {
        $this->product = Product::findOrFail($id);
        $this->name = $this->product->name;
        $this->description = $this->product->description;
        $this->price = $this->product->price;
        $this->category = $this->product->category_id;
        $this->tax = $this->product->tax;
        $this->packaging_amount = $this->product->packaging_amount;
        $this->is_available = $this->product->is_available;

        $decodedMaterials = $this->product->materials;
        $this->materials = is_array($decodedMaterials) ? array_map(function ($material) {
            return [
                'item_id' => $material['item_id'] ?? null,
                'quantity' => $material['quantity'] ?? 0,
            ];
        }, $decodedMaterials) : [];
    }

    public function cancel()
    {
        return redirect()->route('products');
    }

    public function update()
    {
        $this->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'tax' => 'required',
            'category' => 'required|exists:product_categories,id',
            'image' => 'nullable|image|max:5120',
            'is_available' => 'boolean',
            'materials' => 'array',
            'materials.*.item_id' => 'required|exists:recipe_items,id',
            'materials.*.quantity' => 'required|numeric|min:0.01',
        ], [
            'required' => 'لطفا این فیلد را پر کنید!'
        ]);

        $materialsCost = 0;
        foreach ($this->materials as $material) {
            $item = RecipeItem::find($material['item_id'] ?? null);
            if (! $item) {
                continue;
            }
            $quantity = (float) ($material['quantity'] ?? 0);
            $materialsCost += $item->calculateValue() * $quantity;
        }

        $profit = $this->price - $materialsCost;

        $updateData = [
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'tax' => $this->tax,
            'category_id' => $this->category,
            'is_available' => $this->is_available,
            'materials' => $this->materials,
            'profit' => $profit,
            'packaging_amount' => $this->packaging_amount ? $this->packaging_amount : null,
        ];

        $previousImage = $this->product->image;
        $newImage = null;
        if ($this->image) {
            $newImage = $this->image->storePublicly('products', 'public');
            if (! $newImage) {
                $this->addError('image', 'بارگذاری تصویر با مشکل مواجه شد. دوباره تلاش کنید.');
                return;
            }
            $updateData['image'] = $newImage;
        }

        $update = $this->product->update($updateData);

        if ($update) {
            if ($newImage && $previousImage) {
                Storage::disk('public')->delete($previousImage);
            }
            return redirect()->route('products')->with('success', 'محصول مورد نطر با موفقیت ویرایش شد');
        }

        if ($newImage) {
            Storage::disk('public')->delete($newImage);
        }

        return redirect()->back()->with('fail', 'ویرایش محصول با مشکل مواجه شد! دوباره تلاش کنید');
    }

    private function getRecipeItemsForForm()
    {
        return RecipeItem::orderBy('name')->get()->map(function (RecipeItem $item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'cost' => $item->calculateValue(),
            ];
        });
    }

    public function render()
    {
        $categories = ProductCategory::all();
        $recipeItems = $this->getRecipeItemsForForm();
        return view('livewire.products.product-edit', compact('categories', 'recipeItems'));
    }
}
