@extends('layouts.main')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="mb-2 row align-items-center">
                <div class="col-sm-6">
                    <h1>{{ __('Store') }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('Store') }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="mb-4 d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                <div class="btn-group" role="group" aria-label="Store layout view">
                    <button type="button" class="btn btn-primary btn-sm" data-aurora-store-view="cards">
                        <i class="fas fa-th-large mr-1"></i>{{ __('Cards') }}
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm" data-aurora-store-view="table">
                        <i class="fas fa-table mr-1"></i>{{ __('Table') }}
                    </button>
                </div>

                <button type="button" data-toggle="modal" data-target="#redeemVoucherModal" class="btn btn-secondary">
                    <i class="mr-2 fas fa-money-check-alt"></i>{{ __('Redeem code') }}
                </button>
            </div>

            @if ($isStoreEnabled && $shopProducts->count() > 0)
                <div id="auroraStoreCards" class="aurora-store-grid">
                    @foreach ($shopProducts as $shopProduct)
                        <div class="card aurora-store-card">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="aurora-spec-chip">
                                        @if (strtolower($shopProduct->type) == 'credits')
                                            <i class="fa fa-coins text-info"></i>
                                        @elseif (strtolower($shopProduct->type) == 'server slots')
                                            <i class="fa fa-server text-info"></i>
                                        @endif
                                        {{ strtolower($shopProduct->type) == 'credits' ? $credits_display_name : $shopProduct->type }}
                                    </span>
                                    <strong class="h5 mb-0 tabular-nums">{{ Currency::formatToCurrency($shopProduct->price, $shopProduct->currency_code) }}</strong>
                                </div>
                                <h3 class="h5 mb-3">{{ $shopProduct->display }}</h3>
                            </div>
                            <a href="{{ route('checkout', $shopProduct->id) }}"
                               class="btn btn-primary btn-block @cannot('user.shop.buy') disabled @endcannot">
                                {{ __('Purchase') }}
                            </a>
                        </div>
                    @endforeach
                </div>

                <div id="auroraStoreTable" class="card" style="display: none;">
                    <div class="card-header">
                        <h5 class="card-title"><i class="mr-2 fa fa-coins"></i>{{ $credits_display_name }}</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover aurora-table-stack">
                            <thead>
                                <tr>
                                    <th>{{ __('Price') }}</th>
                                    <th>{{ __('Type') }}</th>
                                    <th>{{ __('Description') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($shopProducts as $shopProduct)
                                    <tr>
                                        <td data-label="{{ __('Price') }}" class="tabular-nums font-weight-bold">
                                            {{ Currency::formatToCurrency($shopProduct->price, $shopProduct->currency_code) }}
                                        </td>
                                        <td data-label="{{ __('Type') }}">
                                            {{ strtolower($shopProduct->type) == 'credits' ? $credits_display_name : $shopProduct->type }}
                                        </td>
                                        <td data-label="{{ __('Description') }}">{{ $shopProduct->display }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('checkout', $shopProduct->id) }}"
                                               class="btn btn-primary btn-sm @cannot('user.shop.buy') disabled @endcannot">{{ __('Purchase') }}</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4 class="h6 mb-0">
                        <i class="icon fa fa-ban mr-2"></i>
                        @if ($shopProducts->count() == 0)
                            {{ __('There are no store products available.') }}
                        @else
                            {{ __('The store is not configured yet.') }}
                        @endif
                    </h4>
                </div>
            @endif
        </div>
    </section>

    <script>
        const voucherCode = new URLSearchParams(window.location.search).get('voucher');
        if (voucherCode) {
            $(function () {
                $('#redeemVoucherModal').modal('show');
                $('#redeemVoucherCode').val(voucherCode);
            });
        }
    </script>
@endsection
