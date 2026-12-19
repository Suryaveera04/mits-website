@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <div class="container py-5">

        <h2 class="text-center fw-bold mb-4">Exam Portal</h2>

        <!-- Tabs -->
        <ul class="nav nav-tabs" id="examTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" data-bs-target="#dashboard"
                    type="button" role="tab">Dashboard</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="instructions-tab" data-bs-toggle="tab" data-bs-target="#instructions"
                    type="button" role="tab">Instructions</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="exam-tab" data-bs-toggle="tab" data-bs-target="#exam" type="button"
                    role="tab">Take Exam</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="results-tab" data-bs-toggle="tab" data-bs-target="#results" type="button"
                    role="tab">Results</button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content p-4 border border-top-0 rounded-bottom shadow-sm bg-white" id="examTabsContent">

            <!-- Dashboard -->
            <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
                <h4 class="mb-3">Welcome to the Exam Portal</h4>
                <p>Here you can view your upcoming exams, track your progress, and check results.</p>
            </div>

            <!-- Instructions -->
            <div class="tab-pane fade" id="instructions" role="tabpanel">
                <h4 class="mb-3">Exam Instructions</h4>
                <ul>
                    <li>Read all questions carefully.</li>
                    <li>No negative marking.</li>
                    <li>You must complete the exam within the given duration.</li>
                    <li>Do not refresh or close the browser during the exam.</li>
                </ul>
            </div>

            <!-- Take Exam -->
            <div class="tab-pane fade" id="exam" role="tabpanel">
                <h4 class="mb-3">Sample Questions</h4>
                <form>
                    <div class="mb-3">
                        <label class="form-label">1. What is the capital of India?</label>
                        <div>
                            <input type="radio" name="q1" class="form-check-input"> New Delhi <br>
                            <input type="radio" name="q1" class="form-check-input"> Mumbai <br>
                            <input type="radio" name="q1" class="form-check-input"> Kolkata
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">2. 2 + 2 = ?</label>
                        <div>
                            <input type="radio" name="q2" class="form-check-input"> 3 <br>
                            <input type="radio" name="q2" class="form-check-input"> 4 <br>
                            <input type="radio" name="q2" class="form-check-input"> 5
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">Submit Exam</button>
                </form>
            </div>

            <!-- Results -->
            <div class="tab-pane fade" id="results" role="tabpanel">
                <h4 class="mb-3">Your Results</h4>
                <p>Results will be displayed here after submission.</p>
            </div>

        </div>
    </div>


@endsection