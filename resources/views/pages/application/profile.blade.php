@extends('layouts.base')

@section('main')
    @if (session('success'))
        <div class="alert alert-success rounded-4 text-center">{{ session('success') }}</div>
    @endif

    @if ($applications->isEmpty())
        <div class="alert alert-info rounded-4 text-center">У вас пока нет заявок.</div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-3">
            @foreach ($applications as $application)
                <div class="col">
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
                                Статус заявки:
                                <span class="fw-bold">{{ $application->status?->name ?? 'Не указан' }}</span>
                            </h5>

                            <div class="@if (count($application->status_history) > 0) border-bottom pb-3 mb-1 @endif>
                                @if ($application->review)
                                    <h5 class="card-text">
                                        Ваш комментарий:
                                        <span class="fw-bold">{{ $application->review->text }}</span>
                                    </h5>
                                @else
                                    <x-bf::form url="/create-comment" method="post">
                                        <x-bf::hidden value="{{ $application->id }}" name="application_id" />
                                        <x-bf::textarea label="Комментарий" placeholder="Оставьте комментарий тут..."
                                            rows="1" class="rounded-4" name="text" />
                                        <x-bf::submit class="btn w-100 rounded-4">Оставить комментарий</x-bf::submit>
                                    </x-bf::form>
                                @endif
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
    @endif
@endsection
