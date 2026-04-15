{{--
  $mode: 'show' | 'upload'
  $banks, $ewallets: collections
  $selectedId: optional int
  $selectedIsEwallet: optional bool (tab state)
--}}
@php
    $selectedId = $selectedId ?? null;
    $selectedIsEwallet = $selectedIsEwallet ?? ($selectedId
        ? $ewallets->contains(fn ($e) => (int) $e->id === (int) $selectedId)
        : false);
@endphp

<div class="pay-dest @if($selectedIsEwallet) is-ewallet @endif" data-pay-dest>
    <div class="muted" style="font-weight:800; margin-bottom:10px">Metode pembayaran</div>
    <div class="pay-dest__tabs" role="tablist">
        <label class="pay-dest__tab">
            <input type="radio" name="pay_method_ui" value="bank" @checked(! $selectedIsEwallet)>
            <span>Transfer bank</span>
        </label>
        <label class="pay-dest__tab">
            <input type="radio" name="pay_method_ui" value="ewallet" @checked($selectedIsEwallet)>
            <span>E-Wallet</span>
        </label>
    </div>

    <div class="pay-dest__panel" data-panel="bank">
        @if($banks->isEmpty())
            <p class="muted" style="margin:10px 0 0">Belum ada rekening bank. Hubungi admin.</p>
        @else
            <div class="pay-dest__list">
                @foreach($banks as $d)
                    <button type="button"
                            class="pay-dest__item @if($selectedId !== null && (int) $selectedId === (int) $d->id) is-active @endif"
                            data-id="{{ $d->id }}"
                            data-account-name="{{ e($d->account_name) }}"
                            data-account-number="{{ e($d->account_number) }}">
                        {{ $d->name }}
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <div class="pay-dest__panel" data-panel="ewallet">
        @if($ewallets->isEmpty())
            <p class="muted" style="margin:10px 0 0">Belum ada e-wallet. Hubungi admin.</p>
        @else
            <div class="pay-dest__list">
                @foreach($ewallets as $d)
                    <button type="button"
                            class="pay-dest__item @if($selectedId !== null && (int) $selectedId === (int) $d->id) is-active @endif"
                            data-id="{{ $d->id }}"
                            data-account-name="{{ e($d->account_name) }}"
                            data-account-number="{{ e($d->account_number) }}">
                        {{ $d->name }}
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <div class="pay-dest__detail" data-detail @if(! $selectedId) hidden @endif>
        <div class="muted">Nama / atas nama</div>
        <div class="pay-dest__detail-value" data-field="account-name"></div>
        <div class="muted" style="margin-top:8px">Nomor rekening / ID</div>
        <div class="pay-dest__detail-value pay-dest__detail-number" data-field="account-number"></div>
    </div>

    @if($mode === 'upload')
        <input type="hidden" name="payment_destination_id" value="{{ old('payment_destination_id', $selectedId) }}" data-pay-dest-input>
        @error('payment_destination_id')
            <div class="alert alert--danger" style="margin-top:10px">{{ $message }}</div>
        @enderror
    @endif
</div>
