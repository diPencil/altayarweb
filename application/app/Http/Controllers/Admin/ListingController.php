<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListingRequest;
use App\Models\Listing;
use App\Models\ListingType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = __('Listing Offers');
        $listings = Listing::with('listingType')->latest();

        if ($request->search) {
            $search = $request->search;
            $listings = $listings->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%")
                    ->orWhereHas('listingType', function ($typeQuery) use ($search) {
                        $typeQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%");
            });
        }

        $listings = $listings->paginate(getPaginate());

        return view('admin.listing.index', compact('pageTitle', 'listings'));
    }

    public function create()
    {
        $pageTitle = __('Create Listing');
        $listingTypes = ListingType::active()->latest()->get();
        return view('admin.listing.create', compact('pageTitle', 'listingTypes'));
    }

    public function store(ListingRequest $request)
    {
        $listingType = ListingType::findOrFail($request->listing_type_id);
        $listing = new Listing();
        $listing->title = $request->title;
        $listing->title_ar = $request->title_ar;
        $listing->slug = Str::slug($request->title) . '-' . Str::lower(Str::random(6));
        $listing->listing_type_id = $listingType->id;
        $listing->type = $listingType->getRawOriginal('name');
        $listing->summary = $request->summary;
        $listing->summary_ar = $request->summary_ar;
        $listing->description = $request->description;
        $listing->description_ar = $request->description_ar;
        $listing->city = $request->city;
        $listing->country = $request->country;
        $listing->address = $request->address;
        $listing->start_date = $request->start_date;
        $listing->end_date = $request->end_date;
        $listing->available_times = $this->normalizeAvailableTimes($request->available_times);
        $listing->facilities = $this->normalizeLines($request->facilities);
        $listing->facilities_ar = $this->normalizeLines($request->facilities_ar);
        $listing->includes = $this->normalizeLines($request->includes);
        $listing->includes_ar = $this->normalizeLines($request->includes_ar);
        $listing->excludes = $this->normalizeLines($request->excludes);
        $listing->excludes_ar = $this->normalizeLines($request->excludes_ar);
        $listing->price = $request->price ?? 0;
        $listing->currency = $request->currency;
        $listing->discount = $request->discount;
        $listing->offer_type = $request->offer_type;
        $listing->offer_first_value = $request->offer_first_value;
        $listing->offer_second_value = $request->offer_second_value;
        $listing->offer_text = $request->offer_text;
        $listing->status = $request->status ? 1 : 0;
        $listing->user_id = auth('admin')->id();
        $listing->user_type = 'admin';

        if ($request->hasFile('image')) {
            try {
                $listing->image = fileUploader($request->image, getFilePath('listingImage'));
            } catch (\Exception $exp) {
                $notify[] = ['error', __('Couldn\'t upload your image')];
                return back()->withNotify($notify);
            }
        } elseif ($request->image_url) {
            $listing->image = $request->image_url;
        }

        $listing->save();

        $notify[] = ['success', __('Listing created successfully')];
        return to_route('admin.listing.index')->withNotify($notify);
    }

    public function edit($id)
    {
        $pageTitle = __('Edit Listing');
        $listing = Listing::findOrFail($id);
        $listingTypes = ListingType::active()->latest()->get();
        return view('admin.listing.edit', compact('pageTitle', 'listing', 'listingTypes'));
    }

    public function update(ListingRequest $request, $id)
    {
        $listingType = ListingType::findOrFail($request->listing_type_id);
        $listing = Listing::findOrFail($id);
        $listing->title = $request->title;
        $listing->title_ar = $request->title_ar;
        $listing->slug = Str::slug($request->title) . '-' . Str::lower(Str::random(6));
        $listing->listing_type_id = $listingType->id;
        $listing->type = $listingType->getRawOriginal('name');
        $listing->summary = $request->summary;
        $listing->summary_ar = $request->summary_ar;
        $listing->description = $request->description;
        $listing->description_ar = $request->description_ar;
        $listing->city = $request->city;
        $listing->country = $request->country;
        $listing->address = $request->address;
        $listing->start_date = $request->start_date;
        $listing->end_date = $request->end_date;
        $listing->available_times = $this->normalizeAvailableTimes($request->available_times);
        $listing->facilities = $this->normalizeLines($request->facilities);
        $listing->facilities_ar = $this->normalizeLines($request->facilities_ar);
        $listing->includes = $this->normalizeLines($request->includes);
        $listing->includes_ar = $this->normalizeLines($request->includes_ar);
        $listing->excludes = $this->normalizeLines($request->excludes);
        $listing->excludes_ar = $this->normalizeLines($request->excludes_ar);
        $listing->price = $request->price ?? 0;
        $listing->currency = $request->currency;
        $listing->discount = $request->discount;
        $listing->offer_type = $request->offer_type;
        $listing->offer_first_value = $request->offer_first_value;
        $listing->offer_second_value = $request->offer_second_value;
        $listing->offer_text = $request->offer_text;
        $listing->status = $request->status ? 1 : 0;

        $oldImage = $listing->image;
        $imageChanged = false;

        if ($request->hasFile('image')) {
            try {
                $listing->image = fileUploader($request->image, getFilePath('listingImage'));
                $imageChanged = true;
            } catch (\Exception $exp) {
                $notify[] = ['error', __('Couldn\'t upload your image')];
                return back()->withNotify($notify);
            }
        } elseif ($request->image_url) {
            $listing->image = $request->image_url;
            $imageChanged = $oldImage !== $listing->image;
        }

        $listing->save();

        if ($imageChanged && $oldImage && $oldImage !== $listing->image) {
            $listing->deleteStoredImage($oldImage);
        }

        $notify[] = ['success', __('Listing updated successfully')];
        return to_route('admin.listing.index')->withNotify($notify);
    }

    private function normalizeAvailableTimes(?string $availableTimes): array
    {
        if (!$availableTimes) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $availableTimes))
            ->map(fn ($time) => trim($time))
            ->filter()
            ->values()
            ->all();
    }

    private function normalizeLines(?string $lines): array
    {
        if (!$lines) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $lines))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    public function statusChange($id)
    {
        $listing = Listing::findOrFail($id);
        $listing->status = $listing->status == 1 ? 0 : 1;
        $listing->save();

        $notify[] = ['success', __('Status changed successfully')];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $listing = Listing::findOrFail($id);

        $listing->deleteStoredImage();

        $listing->delete();

        $notify[] = ['success', __('Listing deleted successfully')];
        return back()->withNotify($notify);
    }
}
