@extends('layouts.app')

@section('content')
    <section class="card">
        <div class="card__head">
            <h1 class="title">Buat Booking</h1>
            <span class="badge">{{ $flight->flight_number }}</span>
        </div>
        <div class="card__body">
            <div class="muted">
                {{ $flight->originAirport->city }} ({{ $flight->originAirport->code }})
                →
                {{ $flight->destinationAirport->city }} ({{ $flight->destinationAirport->code }})
                • {{ $flight->departure_date->format('Y-m-d') }} {{ $flight->departure_time }}
            </div>

            <div class="hr"></div>

            <form class="form" method="post" action="{{ route('user.bookings.store') }}">
                @csrf
                <input type="hidden" name="flight_id" value="{{ $flight->id }}">

                <label>
                    Jumlah kursi
                    <input id="seatCountInput" type="number" min="1" max="9" name="seat_count" value="{{ old('seat_count', 1) }}" required>
                    <div class="muted" style="margin-top:6px">Harga per kursi: Rp {{ number_format($flight->price, 0, ',', '.') }}</div>
                </label>

                <div class="hr"></div>

                <div style="font-weight:900; font-size:16px">Data penumpang</div>
                <div class="muted">Jumlah data penumpang harus sama dengan jumlah kursi.</div>
                <div id="passengerList" class="passenger-list"></div>

                @if($errors->any())
                    <div class="alert alert--danger">{{ $errors->first() }}</div>
                @endif

                <div class="split" style="margin-top:12px">
                    <button class="btn btn--primary" type="submit">Buat Booking</button>
                    <a class="btn btn--ghost" href="{{ route('user.flights.show', $flight) }}">Kembali</a>
                </div>
            </form>
        </div>
    </section>

    <template id="passengerTemplate">
        <div class="card passenger-card">
            <div class="card__head">
                <div class="passenger-card__title"></div>
            </div>
            <div class="card__body">
                <div class="row row--2">
                    <label>
                        Nama lengkap
                        <input type="text" data-field="full_name">
                    </label>
                    <label>
                        Nomor identitas (KTP/Paspor)
                        <input type="text" data-field="id_number">
                    </label>
                </div>
                <div class="row row--2">
                    <label>
                        Tanggal lahir
                        <input type="date" data-field="birth_date">
                    </label>
                    <label>
                        Gender
                        <select data-field="gender">
                            <option value="">-- pilih --</option>
                            <option value="M">M</option>
                            <option value="F">F</option>
                        </select>
                    </label>
                </div>
            </div>
        </div>
    </template>

    <script>
        (function () {
            const seatInput = document.getElementById('seatCountInput');
            const passengerList = document.getElementById('passengerList');
            const template = document.getElementById('passengerTemplate');
            const oldPassengers = @json(old('passengers', []));

            if (!seatInput || !passengerList || !template) {
                return;
            }

            const normalizeSeatCount = (value) => {
                const parsed = Number.parseInt(String(value), 10);
                if (Number.isNaN(parsed) || parsed < 1) return 1;
                if (parsed > 9) return 9;
                return parsed;
            };

            const createPassengerCard = (index) => {
                const card = template.content.firstElementChild.cloneNode(true);
                card.querySelector('.passenger-card__title').textContent = `Penumpang ${index + 1}`;

                const saved = oldPassengers[index] || {};
                card.querySelectorAll('[data-field]').forEach((field) => {
                    const key = field.dataset.field;
                    field.name = `passengers[${index}][${key}]`;
                    if (key === 'full_name') {
                        field.required = true;
                    }
                    field.value = saved[key] ?? '';
                });

                return card;
            };

            const renderPassengers = () => {
                const seatCount = normalizeSeatCount(seatInput.value);
                seatInput.value = seatCount;
                passengerList.innerHTML = '';

                for (let i = 0; i < seatCount; i += 1) {
                    passengerList.appendChild(createPassengerCard(i));
                }
            };

            seatInput.addEventListener('input', renderPassengers);
            renderPassengers();
        })();
    </script>
@endsection

