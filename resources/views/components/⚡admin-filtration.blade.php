<?php

use Livewire\Component;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Status;
use App\Models\Room;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Livewire\Attributes\Computed;

new class extends Component {
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    #[Url]
    public string $search = '';

    #[Url]
    public string $status_id = '';

    #[Url]
    public string $room_id = '';

    #[Url]
    public string $payment_id = '';

    #[Url]
    public string $sort = 'date_desc';

    public function updated($property): void
    {
        if (in_array($property, ['search', 'status_id', 'room_id', 'payment_id', 'sort'])) {
            $this->resetPage();
        }
    }

    public function clearFilters()
    {
        $this->reset('search', 'status_id', 'room_id', 'payment_id', 'sort');

        $this->resetPage();
    }

    #[Computed]
    public function statuses(): array
    {
        return Status::pluck('name', 'id')->all();
    }

    #[Computed]
    public function rooms(): array
    {
        return Room::pluck('name', 'id')->all();
    }

    #[Computed]
    public function payments(): array
    {
        return Payment::pluck('name', 'id')->all();
    }

    #[Computed]
    public function applications()
    {
        $query = Application::with(['room', 'payment', 'status', 'review', 'user', 'status_history']);

        if ($this->search !== '') {
            $query->whereHas('room', function ($q) {
                $q->where('name', 'like', "%{$this->search}%");
            });
        }

        if ($this->status_id !== '') {
            $query->where('status_id', $this->status_id);
        }

        if ($this->room_id !== '') {
            $query->where('room_id', $this->room_id);
        }

        if ($this->payment_id !== '') {
            $query->where('payment_id', $this->payment_id);
        }

        return $query->orderBy('conf_start', $this->sort === 'date_desc' ? 'desc' : 'asc')->paginate(3);
    }
};
?>

<div>
    <div class="p-3 background-dark-blue rounded-4 mb-3">
        <form method="GET" wire:submit.prevent>
            <div class="row g-3 background-dark-blue rounded-3">
                <div class="col-12 col-lg-4">
                    <input type="text" name="search" class="form-control rounded-4" id="search"
                        placeholder="Поиск по названию" wire:model.live.debounce.500ms="search">
                </div>

                <div class="col-12 col-lg-4">
                    <select class="form-select rounded-4" name="status_id" wire:model.live="status_id">
                        <option value="">Все статусы</option>
                        @foreach ($this->statuses as $id => $status)
                            <option value="{{ $id }}">{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-4">
                    <select class="form-select rounded-4" name="room_id" wire:model.live="room_id">
                        <option value="">Все залы</option>
                        @foreach ($this->rooms as $id => $room)
                            <option value="{{ $id }}">{{ $room }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-6">
                    <select class="form-select rounded-4" name="payment_id" wire:model.live="payment_id">
                        <option value="">Типы оплаты</option>
                        @foreach ($this->payments as $id => $payment)
                            <option value="{{ $id }}">{{ $payment }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-6">
                    <select class="form-select rounded-4" name="sort" wire:model.live="sort">
                        <option value="date_desc">Сначала новые</option>
                        <option value="date_asc">Сначала старые</option>
                    </select>
                </div>

                <div class="col-12">
                    <button wire:click="clearFilters" class="btn rounded-4 w-100">Сбросить</button>
                </div>
            </div>
        </form>
    </div>

    @if ($this->applications->isEmpty())
        <div class="alert alert-info rounded-4 text-center">Ничего не найдено.</div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-3">
            @foreach ($this->applications as $application)
                <div class="col" wire:key="application-{{ $application->id }}">
                    <div class="card w-100 h-100 shadow-sm">
                        @if ($application->room)
                            <img src="{{ asset("web/photos/conf/conf-{$application->room->id}.{$application->room->photo}") }}"
                                class="card-img-top" alt="Фото конференции" loading="lazy">
                        @endif

                        <div class="card-body d-flex flex-column gap-2 justify-content-between">
                            <h5 class="card-title fw-bold border-bottom pb-3">
                                {{ $application->room?->name ?? 'Зал не указан' }}
                            </h5>

                            <h5 class="card-text">
                                Дата начала:
                                <span class="fw-bold">{{ $application->conf_start?->format('d.m.Y в H:i') }}</span>
                            </h5>

                            <h5 class="card-text">
                                Тип оплаты:
                                <span class="fw-bold">{{ $application->payment?->name ?? 'Не указан' }}</span>
                            </h5>

                            <h5 class="card-text">
                                Пользователь:
                                <span class="fw-bold">{{ $application->user?->login ?? 'Не указан' }}</span>
                            </h5>

                            <div class="card-text @if (count($application->status_history) > 0) border-bottom pb-3 mb-1 @endif">
                                <x-bf::form url="/switch-status" method="post" disable-errors>
                                    <x-bf::select name="status_id" label="Статус заявки" :choices="$this->statuses"
                                        placeholder="Выберите статус" :selected="$application->status_id" class="rounded-4" />
                                    <x-bf::hidden name="application_id" :value="$application->id" />
                                    <x-bf::submit class="rounded-4 btn w-100">Изменить статус</x-bf::submit>
                                </x-bf::form>
                            </div>

                            @foreach ($application->status_history as $switch_status)
                                <h4 class="fs-6 fw-normal border-bottom pb-3 mb-1">
                                    Обновлён статус - "{{ $switch_status->status->name }}" в
                                    {{ $switch_status->created_at->format('d.m.Y в H:i') }}
                                </h4>
                            @endforeach

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $this->applications->links() }}
    @endif
</div>
