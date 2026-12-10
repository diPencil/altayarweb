<div class="card admin-status-stats mb-4">
    <div class="admin-status-stats__grid admin-status-stats__grid--{{ count($cards) }}" style="--status-stat-columns: {{ $columns }};">
        @foreach ($cards as $card)
            <div class="admin-status-stat {{ $card['active'] ? 'is-active' : '' }}">
                <a
                    href="{{ $card['url'] }}"
                    class="admin-status-stat__link"
                    title="{{ __($card['label']) }}"
                    aria-label="{{ __($card['label']) }}: {{ number_format($card['value']) }}"
                    @if ($card['active']) aria-current="page" @endif
                ></a>
                <div class="admin-status-stat__icon" aria-hidden="true">
                    <i class="{{ $card['icon'] }}"></i>
                </div>
                <div class="admin-status-stat__content">
                    <h5>{{ number_format($card['value']) }}</h5>
                    <span>@lang($card['label'])</span>
                </div>
            </div>
        @endforeach
    </div>
</div>

@push('style')
    <style>
        .admin-status-stats {
            padding: 1rem;
            border: 0;
        }

        .admin-status-stats__grid {
            display: grid;
            grid-template-columns: repeat(var(--status-stat-columns), minmax(0, 1fr));
        }

        .admin-status-stat {
            position: relative;
            display: flex;
            align-items: center;
            min-width: 0;
            min-height: 80px;
            padding: 0.75rem 1.25rem;
            border-inline-end: 1px solid #ebeefd;
            transition: background-color 180ms ease, box-shadow 180ms ease;
        }

        .admin-status-stat:last-child {
            border-inline-end: 0;
        }

        .admin-status-stat:hover,
        .admin-status-stat.is-active {
            background: rgba(57, 191, 249, 0.08);
        }

        .admin-status-stat.is-active {
            box-shadow: inset 0 -3px 0 var(--primary);
        }

        .admin-status-stat__link {
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        .admin-status-stat__icon {
            flex: 0 0 48px;
            width: 48px;
            font-size: 36px;
            line-height: 1;
            color: var(--primary);
        }

        .admin-status-stat__content {
            min-width: 0;
            flex: 1;
            text-align: center;
        }

        .admin-status-stat__content h5 {
            margin-bottom: 0.3rem;
            color: #344767;
        }

        .admin-status-stat__content span {
            display: block;
            color: #6b7894;
            font-size: 0.875rem;
            line-height: 1.25;
        }

        @media (max-width: 991px) {
            .admin-status-stats__grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-status-stat {
                border-bottom: 1px solid #ebeefd;
            }

            .admin-status-stat:nth-child(2n) {
                border-inline-end: 0;
            }

            .admin-status-stats__grid--4 .admin-status-stat:nth-last-child(-n + 2),
            .admin-status-stats__grid--3 .admin-status-stat:last-child {
                border-bottom: 0;
            }

            .admin-status-stats__grid--3 .admin-status-stat:last-child {
                grid-column: 1 / -1;
                border-inline-end: 0;
            }
        }

        @media (max-width: 575px) {
            .admin-status-stats__grid {
                grid-template-columns: 1fr;
            }

            .admin-status-stats__grid--3 .admin-status-stat:last-child {
                grid-column: auto;
            }

            .admin-status-stat,
            .admin-status-stat:nth-child(2n) {
                border-inline-end: 0;
            }

            .admin-status-stats__grid .admin-status-stat:not(:last-child) {
                border-bottom: 1px solid #ebeefd;
            }

            .admin-status-stats__grid .admin-status-stat:last-child {
                border-bottom: 0;
            }
        }
    </style>
@endpush
