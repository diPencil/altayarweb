@extends('admin.layouts.app')
@section('panel')
    @php
        $searchParams = $search !== '' ? ['search' => $search] : [];
    @endphp

    @include('admin.components.status_stats', [
        'columns' => 4,
        'cards' => [
            ['label' => 'Total Subscriptions', 'value' => $stats['all'], 'icon' => 'las la-id-card', 'url' => route('admin.membership.subscriptions', $searchParams), 'active' => $activeStatus === 'all'],
            ['label' => 'Active Subscriptions', 'value' => $stats['active'], 'icon' => 'las la-check-circle', 'url' => route('admin.membership.subscriptions', array_merge(['status' => 'active'], $searchParams)), 'active' => $activeStatus === 'active'],
            ['label' => 'Pending Subscriptions', 'value' => $stats['pending'], 'icon' => 'las la-clock', 'url' => route('admin.membership.subscriptions', array_merge(['status' => 'pending'], $searchParams)), 'active' => $activeStatus === 'pending'],
            ['label' => 'Expired Subscriptions', 'value' => $stats['expired'], 'icon' => 'las la-calendar-times', 'url' => route('admin.membership.subscriptions', array_merge(['status' => 'expired'], $searchParams)), 'active' => $activeStatus === 'expired'],
        ],
    ])

    <div class="card b-radius--10 mb-4">
        <div class="card-body">
            <form action="{{ route('admin.membership.subscriptions') }}" method="GET">
                @if($activeStatus !== 'all')
                    <input type="hidden" name="status" value="{{ $activeStatus }}">
                @endif
                <div class="row g-3 align-items-end">
                    <div class="col-lg-10 col-md-9">
                        <label class="form-label" for="subscriptionSearch">@lang('Search Subscriptions')</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="las la-search"></i></span>
                            <input
                                type="search"
                                id="subscriptionSearch"
                                name="search"
                                class="form-control"
                                value="{{ $search }}"
                                placeholder="@lang('Search by customer, email, member code, or plan')"
                            >
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn--primary flex-grow-1" title="@lang('Search')">
                            <i class="las la-search"></i> @lang('Search')
                        </button>
                        @if($search !== '')
                            <a href="{{ route('admin.membership.subscriptions', $activeStatus !== 'all' ? ['status' => $activeStatus] : []) }}" class="btn btn-outline--dark" title="@lang('Clear')" aria-label="@lang('Clear')">
                                <i class="las la-times"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card b-radius--10">
        <div class="card-body p-0">
            <div class="table-responsive admin-table-responsive">
                <table class="table table--light style--two">
                    <thead>
                        <tr>
                            <th>@lang('User')</th>
                            <th>@lang('Plan')</th>
                            <th>@lang('Start')</th>
                            <th>@lang('End')</th>
                            <th>@lang('Status')</th>
                            <th>@lang('Action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscriptions as $subscription)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $subscription->user?->username }}</span>
                                    <br><small class="text-muted">{{ $subscription->user?->email }}</small>
                                    <br><small class="text--primary">{{ $subscription->member_code }}</small>
                                </td>
                                <td>{{ is_rtl() && $subscription->plan?->name_ar ? $subscription->plan?->name_ar : $subscription->plan?->name }}</td>
                                <td>{{ showDateTime($subscription->start_date, 'd M Y') }}</td>
                                <td>{{ $subscription->end_date ? showDateTime($subscription->end_date, 'd M Y') : __('Lifetime') }}</td>
                                <td>
                                    <span class="badge {{ $subscription->status == 1 ? 'badge--success' : ($subscription->status == 0 ? 'badge--warning' : 'badge--danger') }}">
                                        {{ $subscription->status == 1 ? __('Active') : ($subscription->status == 0 ? __('Pending') : __('Expired')) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.membership.subscriptions.edit', $subscription->id) }}" class="btn btn-sm btn--primary">
                                        <i class="la la-edit"></i> @lang('Edit')
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="100%" class="text-muted text-center">{{ __($emptyMessage) }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($subscriptions->hasPages())
            <div class="card-footer">{{ $subscriptions->links() }}</div>
        @endif
    </div>
@endsection
