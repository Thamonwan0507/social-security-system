@extends('layouts.app')

@section('title', 'แบบประเมินสิทธิกรณีว่างงาน')

@section('content')

<section class="assessment-page">
    <div class="main-container assessment-wrapper">

        <a
            href="{{ $step > 1
                ? route('assessment.show', ['step' => $step - 1])
                : route('benefits.index') }}"
            class="assessment-back"
        >
            <span>←</span>
            ย้อนกลับ
        </a>

        <div class="assessment-top">
            <div>
                <p class="assessment-label">
                    แบบประเมินสิทธิกรณีว่างงาน
                </p>

                <h1>
                    ตรวจสอบสิทธิของคุณ
                </h1>
            </div>

            <div class="assessment-count">
                ข้อที่ {{ $step }} จาก {{ $totalQuestions }}
            </div>
        </div>

        <div class="assessment-progress">
            <div
                class="assessment-progress-bar"
                style="width: {{ ($step / $totalQuestions) * 100 }}%"
            ></div>
        </div>

        <div class="assessment-question-card">

            <div class="question-badge">
                {{ $step }}
            </div>

            <div class="question-content">
                <h2>
                    {{ $question['question'] }}
                </h2>

                <p>
                    {{ $question['help'] }}
                </p>
            </div>

            <form
                method="POST"
                action="{{ route('assessment.store', ['step' => $step]) }}"
                class="assessment-form"
            >
                @csrf

                <div class="assessment-options">
                    @foreach ($question['choices'] as $value => $label)

                        <label class="assessment-option">
                            <input
                                type="radio"
                                name="answer"
                                value="{{ $value }}"
                                @checked(
                                    ($answers[$question['name']] ?? '') === $value
                                )
                            >

                            <span class="assessment-radio"></span>

                            <span class="assessment-option-text">
                                {{ $label }}
                            </span>
                        </label>

                    @endforeach
                </div>

                @error('answer')
                    <p class="assessment-error">
                        {{ $message }}
                    </p>
                @enderror

                <div class="assessment-footer">

                    @if ($step > 1)
                        <a
                            href="{{ route('assessment.show', ['step' => $step - 1]) }}"
                            class="assessment-previous-button"
                        >
                            ← ข้อก่อนหน้า
                        </a>
                    @else
                        <span></span>
                    @endif

                    <button
                        type="submit"
                        class="assessment-next-button"
                    >
                        <span>
                            {{ $step === $totalQuestions
                                ? 'ส่งแบบประเมิน'
                                : 'ข้อต่อไป' }}
                        </span>

                        <span class="assessment-button-arrow">
                            →
                        </span>
                    </button>

                </div>
            </form>

        </div>

    </div>
</section>

@endsection