<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Online Examination - MEDIVANCE</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}" />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      rel="stylesheet"
    />
    <link
      href="{{ asset('css/student-portal.css') }}?v={{ filemtime(public_path('css/student-portal.css')) }}"
      rel="stylesheet"
    />
  </head>

  <body>
    @php
      $subjectLabel = $subject ? ucfirst($subject) : 'Physics, Chemistry & Biology';
      $examTitle = $subject ? ucfirst($subject).' Practice Test' : 'NEET Mock Test - 01';
      $letters = ['A', 'B', 'C', 'D'];
      $totalQuestions = count($questions);
      $maxMarks = $totalQuestions * 4;
    @endphp

    <!-- HEADER -->
    <header class="exam-header">
      <a href="{{ route('student.dashboard') }}" class="exam-brand text-decoration-none text-white">
        <i class="bi bi-mortarboard-fill"></i>
        MEDIVANCE
      </a>

      <div class="text-center">
        <small class="d-none d-sm-block">{{ strtoupper($subject ? $subject.' PRACTICE TEST' : 'NEET FULL MOCK TEST') }}</small>
        <strong style="font-size: 12px">Online Examination · {{ $student->student_name }}</strong>
      </div>

      <div class="d-flex align-items-center gap-2">
        <div class="timer-box" id="timer" data-duration-seconds="10800">
          <i class="bi bi-clock me-1"></i> 03:00:00
        </div>
        <a href="{{ route('student.dashboard') }}" class="btn btn-sm btn-outline-light d-none d-md-inline-flex align-items-center">
          <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
      </div>
    </header>

    <div class="exam-container">
      <!-- EXAM INFO -->
      <div class="exam-info">
        <div>
          <h5>{{ $examTitle }}</h5>
          <small>{{ $subjectLabel }} | MCQ Examination</small>
        </div>

        <div class="text-end">
          <span class="badge bg-primary" id="questionCount">Question 1 of {{ $totalQuestions }}</span>
          <div class="small text-muted mt-1">Maximum Marks: {{ $maxMarks }}</div>
        </div>
      </div>

      <div class="row g-3">
        <!-- QUESTION AREA -->
        <div class="col-lg-8">
          <div class="question-card active">
            <div class="question-top">
              <div class="question-number" id="questionNumber">Question 01</div>
            </div>

            <div id="questionList">
              @foreach ($questions as $index => $question)
                <div
                  class="question-block {{ $index === 0 ? 'active' : '' }}"
                  data-question="{{ $index }}"
                  data-correct="{{ $question['correct'] }}"
                >
                  <div class="question-heading">
                    <span class="question-number">Q.{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="question-type">{{ $question['subject'] ?? 'Single Correct' }}</span>
                  </div>

                  <div class="question-text">{{ $question['text'] }}</div>

                  <div class="options-container">
                    @foreach ($question['options'] as $optIndex => $option)
                      <label class="option-item">
                        <input type="radio" name="answer{{ $index }}" value="{{ $optIndex }}" />
                        <span class="option-letter">{{ $letters[$optIndex] ?? chr(65 + $optIndex) }}</span>
                        <span class="option-text">{{ $option }}</span>
                      </label>
                    @endforeach
                  </div>
                </div>
              @endforeach
            </div>

            <!-- ACTIONS -->
            <div class="exam-actions">
              <button
                type="button"
                class="btn btn-prev px-3"
                id="prevBtn"
                onclick="previousQuestion()"
              >
                <i class="bi bi-arrow-left me-1"></i> Previous
              </button>

              <button
                type="button"
                class="btn-review"
                id="reviewBtn"
                onclick="toggleReview()"
              >
                <i class="bi bi-bookmark"></i>
                Mark for Review
              </button>

              <button
                type="button"
                class="btn btn-next px-4"
                id="nextBtn"
                onclick="nextQuestion()"
              >
                <span id="nextBtnText">Save &amp; Next</span>
                <i class="bi bi-arrow-right ms-1" id="nextBtnIcon"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- QUESTION PALETTE -->
        <div class="col-lg-4">
          <div class="palette-card">
            <!-- PALETTE HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 class="mb-0">
                <i class="bi bi-grid-3x3-gap me-2"></i>Question Palette
              </h6>

              <span class="badge bg-primary" id="totalQuestionCount">{{ $totalQuestions }} Questions</span>
            </div>

            <!-- QUESTION STATUS SUMMARY -->
            <div class="row g-2 mb-3">
              <div class="col-6">
                <div class="palette-summary answered-summary">
                  <span class="summary-icon">
                    <i class="bi bi-check-circle-fill"></i>
                  </span>
                  <div>
                    <strong id="paletteAnswered">0</strong>
                    <small>Answered</small>
                  </div>
                </div>
              </div>

              <div class="col-6">
                <div class="palette-summary notanswered-summary">
                  <span class="summary-icon">
                    <i class="bi bi-circle"></i>
                  </span>
                  <div>
                    <strong id="paletteNotAnswered">0</strong>
                    <small>Not Answered</small>
                  </div>
                </div>
              </div>

              <div class="col-6">
                <div class="palette-summary review-summary">
                  <span class="summary-icon">
                    <i class="bi bi-bookmark-check-fill"></i>
                  </span>
                  <div>
                    <strong id="paletteReview">0</strong>
                    <small>Marked for Review</small>
                  </div>
                </div>
              </div>

              <div class="col-6">
                <div class="palette-summary notvisited-summary">
                  <span class="summary-icon">
                    <i class="bi bi-dash-circle"></i>
                  </span>
                  <div>
                    <strong id="paletteNotVisited">{{ $totalQuestions }}</strong>
                    <small>Not Visited</small>
                  </div>
                </div>
              </div>
            </div>

            <hr />

            <!-- QUESTION GRID -->
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 class="mb-0">Questions</h6>
              <small class="text-muted">Click to navigate</small>
            </div>

            <div class="palette-grid" id="questionPalette"></div>

            <!-- LEGEND -->
            <div class="palette-legend mt-3">
              <div>
                <span class="legend-dot" style="background: #159665"></span>
                Answered
              </div>

              <div>
                <span class="legend-dot" style="background: #e9edf3"></span>
                Not Answered
              </div>

              <div>
                <span class="legend-dot" style="background: #f0ad24"></span>
                Review
              </div>

              <div>
                <span class="legend-dot" style="background: #9dc4ff"></span>
                Current
              </div>
            </div>

            <!-- PROGRESS -->
            <div class="mt-4">
              <div class="d-flex justify-content-between mb-2">
                <small class="text-muted">Exam Progress</small>
                <strong class="small" id="progressPercentage">0%</strong>
              </div>

              <div class="exam-progress">
                <div
                  class="progress-bar"
                  id="progressBar"
                  style="width: 0%; height: 100%"
                ></div>
              </div>

              <div class="d-flex justify-content-between small text-muted">
                <span>Answered</span>
                <strong id="answeredCount">0 / {{ $totalQuestions }}</strong>
              </div>
            </div>

            <!-- SUBMIT -->
            <button
              type="button"
              class="btn btn-submit w-100 mt-4"
              onclick="submitExam(false)"
            >
              <i class="bi bi-send-check me-2"></i>
              Submit Exam
            </button>

            <div class="text-center mt-3">
              <small class="text-muted">
                <i class="bi bi-shield-check me-1"></i>
                Review your answers before submitting.
              </small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- RESULT MODAL -->
    <div
      class="modal fade"
      id="resultModal"
      tabindex="-1"
      data-bs-backdrop="static"
      data-bs-keyboard="false"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div
          class="modal-content border-0 shadow-lg"
          style="border-radius: 16px"
        >
          <div class="modal-body text-center p-4">
            <div class="result-icon mb-3">
              <i class="bi bi-trophy-fill"></i>
            </div>

            <h3 class="fw-bold">Exam Submitted!</h3>
            <p class="text-muted">Your final result is ready.</p>

            <h1 class="text-primary fw-bold mt-4" id="resultMarks">0 / {{ $maxMarks }}</h1>

            <p class="text-muted">Total Marks Obtained</p>

            <div class="progress mb-2" style="height: 10px">
              <div
                class="progress-bar bg-success"
                id="resultProgress"
                style="width: 0%"
              ></div>
            </div>

            <h5 id="resultPercentage" class="fw-bold mb-4">0%</h5>

            <div class="row g-2">
              <div class="col-6">
                <div class="result-box bg-success-subtle text-success">
                  <h3 id="correctCount">0</h3>
                  <small>Correct Answers</small>
                </div>
              </div>

              <div class="col-6">
                <div class="result-box bg-danger-subtle text-danger">
                  <h3 id="wrongCount">0</h3>
                  <small>Wrong Answers</small>
                </div>
              </div>

              <div class="col-6">
                <div class="result-box bg-warning-subtle text-warning">
                  <h3 id="unansweredCount">0</h3>
                  <small>Skipped</small>
                </div>
              </div>

              <div class="col-6">
                <div class="result-box bg-primary-subtle text-primary">
                  <h3 id="totalCount">{{ $totalQuestions }}</h3>
                  <small>Total Questions</small>
                </div>
              </div>
            </div>

            <h5 id="resultStatus" class="mt-4 fw-bold"></h5>

            <div class="d-flex justify-content-center gap-2 mt-3">
              <a href="{{ route('student.dashboard') }}" class="btn btn-primary px-4">
                Back to Dashboard
              </a>
              <button
                type="button"
                class="btn btn-outline-secondary px-4"
                onclick="location.reload()"
              >
                Retake Exam
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/student-portal.js') }}?v={{ filemtime(public_path('js/student-portal.js')) }}"></script>
  </body>
</html>
