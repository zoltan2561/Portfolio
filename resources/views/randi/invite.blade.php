@extends('layouts.randi')
@section('content')
@php
    $value = fn($name, $default = '') => $draft[$name] ?? $default;
    $data = array_intersect_key($draft, array_flip(['date_mode', 'preferred_date', 'time_window', 'activity', 'custom_activity', 'note']));
    if (!$saved) {
        $data['activity'] = 'surprise';
        $data['custom_activity'] = null;
    }
    $step = in_array($step, ['activity', 'joy'], true) ? 'date' : $step;
    $config = ['demo' => $demo, 'identity' => $identity, 'key' => $key, 'step' => $step, 'draft' => $data, 'calendar' => $calendar, 'responseUrl' => $responseUrl, 'activities' => array_intersect_key(config('randi.activities'), [$data['activity'] ?? '' => true]), 'timeWindows' => config('randi.time_windows')];
@endphp
@if($demo)<p class="demo-badge"><span aria-hidden="true">✧</span> Bemutató · a válaszodat nem mentjük el</p>@endif
<article class="randi-card" id="randi-app" data-initial-step="{{ $step }}" data-current-step="{{ $step }}">
    <div class="card-stamp" aria-hidden="true">csak neked <span>♡</span></div>
    <nav class="step-indicator" aria-label="A randiterv lépései" @if(!in_array($step, ['date', 'review'])) hidden @endif>
        <span data-progress="date"><b>1</b> Időpont</span><span data-progress="review"><b>2</b> Terv</span>
    </nav>
    <div id="randi-errors" class="form-errors" role="alert" @if(!$errors->any()) hidden @endif>
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
    <form id="randi-form" action="{{ $formUrl }}" method="post" novalidate>
        @csrf
        <input type="hidden" name="activity" value="{{ $data['activity'] ?? '' }}">
        <input type="hidden" name="submission_key" value="{{ $key }}">
        <section data-step="invite" @if($step !== 'invite') hidden @endif>
            @include('randi.partials.cat')
            <p class="eyebrow">{{ $invite->recipient_name ? 'Szia, '.$invite->recipient_name.'!' : 'Szia!' }}</p>
            <h1 tabindex="-1">Eljössz velem<br>egy randira? <span class="title-heart" aria-hidden="true">♡</span></h1>
            @if($invite->intro_message)
                <p class="personal-note">{{ $invite->intro_message }}</p>
            @else
                <p class="lead">Van egy ötletem kettőnknek. Mit szólsz?</p>
            @endif
            <div class="answer-arena" id="answer-arena">
                <button class="button primary yes-button" type="submit" name="action" value="start" data-go="date">Igen, menjünk <span aria-hidden="true">→</span></button>
                <button class="button secondary no-button" id="playful-no" type="submit" formaction="{{ $responseUrl }}" name="decision" value="declined" data-decline>Nem 🙈</button>
            </div>
            <p class="playful-message" id="playful-message" aria-live="polite"></p>
            <button class="text-button decline-button" type="submit" formaction="{{ $responseUrl }}" name="decision" value="declined" data-decline>Most inkább kihagyom</button>
            <p class="signature"><span>{{ $invite->sender_name }}</span></p>
        </section>
        <section data-step="date" @if($step !== 'date') hidden @endif>
            <p class="eyebrow">Az időpont</p><h1 tabindex="-1">Mikor érsz rá?</h1>
            <p class="lead">A program meglepetés, a szervezést bízd rám.</p>
            <fieldset class="date-modes"><legend class="sr-only">Az időpont megadása</legend>
                <label class="choice mode-choice"><input type="radio" name="date_mode" value="specific_date" @checked($value('date_mode', 'specific_date') === 'specific_date')><span>Tudok egy napot</span></label>
                <label class="choice mode-choice"><input type="radio" name="date_mode" value="discuss_later" @checked($value('date_mode') === 'discuss_later')><span>Még egyeztessük</span></label>
            </fieldset>
            <div id="specific-date-fields">
                <label class="field-label" for="preferred-date">Melyik nap?</label>
                <input id="preferred-date" class="field" type="date" name="preferred_date" value="{{ $value('preferred_date') }}" min="{{ $calendar['today'] }}" max="{{ $calendar['max'] }}" aria-describedby="error-preferred_date">
                <p class="field-error" id="error-preferred_date" data-error="preferred_date">{{ $errors->first('preferred_date') }}</p>
                <div class="quick-dates" id="quick-dates" hidden><button type="button" data-weekday="5">Péntek</button><button type="button" data-weekday="6">Szombat</button><button type="button" data-weekday="0">Vasárnap</button></div>
                <fieldset class="time-choices"><legend>Mikor érnél rá?</legend>
                    @foreach(config('randi.time_windows') as $id => $window)
                    <label class="choice"><input type="radio" name="time_window" value="{{ $id }}" @checked($value('time_window') === $id)><span>{{ $window[0] }} @if($window[1])<small>{{ $window[1] }}</small>@endif</span></label>
                    @endforeach
                </fieldset>
                <p class="field-error" id="error-time_window" data-error="time_window">{{ $errors->first('time_window') }}</p>
            </div>
            <div class="step-actions"><button class="text-button" type="submit" name="action" value="invite" data-go="invite">← Vissza</button><button class="button primary" type="submit" name="action" value="review" data-go="review">Nézzük a tervet <span aria-hidden="true">→</span></button></div>
        </section>
        <section data-step="review" @if($step !== 'review') hidden @endif>
            <p class="eyebrow">Az időpontunk</p><h1 tabindex="-1">Így jó lesz neked?</h1>
            @include('randi.partials.summary', ['payload' => $data])
            <div class="edit-actions"><button type="submit" class="text-button" name="action" value="edit_date" data-go="date">Időpont módosítása</button></div>
            @if($demo)<p class="privacy-note">Ez csak egy bemutató. A választásaidat nem mentjük el.</p>@endif
            <button class="button primary full-width" type="submit" formaction="{{ $responseUrl }}" name="decision" value="accepted" data-send>Mehet így</button>
            <button class="text-button decline-button" type="submit" formaction="{{ $responseUrl }}" name="decision" value="declined" data-decline>Most inkább kihagyom</button>
        </section>
        <section data-step="success" @if($step !== 'success') hidden @endif>
            @include('randi.partials.cat')
            <p class="eyebrow" data-success-label>{{ $demo ? 'A demó végére értél · nincs mentés' : 'Időpontválasz elmentve.' }}</p>
            <h1 tabindex="-1">Örülök, hogy jössz.</h1>
            <p class="lead" data-success-copy>{{ $demo ? 'Éles meghívóban itt lenne a mentett válaszod. Ebben a bemutatóban nem mentettünk semmit.' : 'Majd írok, mikor és hol találkozunk.' }}</p>
            @include('randi.partials.summary', ['payload' => $data])
            <p class="signature">{{ $invite->sender_name }} <span aria-hidden="true">♡</span></p>
        </section>
        <section data-step="declined" @if($step !== 'declined') hidden @endif>
            @include('randi.partials.cat')
            <h1 tabindex="-1">Rendben, köszi,<br>hogy jelezted.</h1><p class="lead">Semmi gond.</p>
            <p class="quiet-note">{{ $demo ? 'Bemutató: ezt a választ nem mentettük el.' : 'A válaszodat elmentettem.' }}</p>
        </section>
    </form>
    <div id="confetti" aria-hidden="true"></div>
</article>
<script type="application/json" id="randi-config">{!! json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection
