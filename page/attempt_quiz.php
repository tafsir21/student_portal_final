<?php 
    include '../config.php';
    include '../route.php';

    auth_check($page_url);
    
    $quiz_id = $_GET['quiz_id'] ?? null;
    if(!$quiz_id) { header("Location: index.php"); exit; }

    // 1. Fetch Quiz Info
    $q_stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
    $q_stmt->execute([$quiz_id]);
    $quiz_info = $q_stmt->fetch(PDO::FETCH_ASSOC);

    if(!$quiz_info) { die("Quiz not found"); }

    // 2. Fetch Questions & Options
    // We fetch everything now so the JS can handle the UI instantly without reloading
    $sql = "SELECT q.id as q_id, q.question, q.point_per_question,
                   o.id as o_id, o.option_text
            FROM quiz_questions q
            LEFT JOIN quiz_options o ON q.id = o.quiz_question_id
            WHERE q.quiz_id = ?
            ORDER BY q.id ASC, RAND()"; // Questions in order, Options shuffled
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$quiz_id]);
    $raw_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Structure Data for JavaScript
    $questions = [];
    foreach($raw_data as $row) {
        $qid = $row['q_id'];
        if(!isset($questions[$qid])) {
            $questions[$qid] = [
                'id' => $qid,
                'text' => $row['question'],
                'points' => $row['point_per_question'],
                'options' => []
            ];
        }
        if($row['o_id']) {
            $questions[$qid]['options'][] = [
                'id' => $row['o_id'],
                'text' => $row['option_text']
            ];
        }
    }
    // Re-index array for JS (0, 1, 2...)
    $questions = array_values($questions);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($quiz_info['name']) ?> | Attempt</title>
    <?php include ROOT_PATH . "file/css_file.php"; ?>
    <style>
        .option-card {
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid #dee2e6;
        }
        .option-card:hover { background-color: #f8f9fa; }
        .option-card.selected {
            background-color: #e7f1ff;
            border-color: #0d6efd;
            font-weight: 500;
        }
        .palette-btn {
            width: 40px;
            height: 40px;
            font-size: 0.9rem;
        }
        /* Hide Quiz UI initially */
        #quizInterface { display: none; }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-light bg-white shadow-sm">
        <div class="container">
            <span class="navbar-brand mb-0 h1">StudentPortal <span class="text-primary">Exam Mode</span></span>
            <div id="timerDisplay" class="fw-bold fs-5 font-monospace text-danger"></div>
        </div>
    </nav>

    <div class="container py-5">
        
        <div id="startScreen" class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <i class="bi bi-journal-text text-primary" style="font-size: 4rem;"></i>
                        </div>
                        <h2 class="fw-bold mb-3"><?= htmlspecialchars($quiz_info['name']) ?></h2>
                        
                        <div class="row justify-content-center g-3 mb-4">
                            <div class="col-auto">
                                <span class="badge bg-light text-dark border p-2">
                                    <i class="bi bi-question-circle me-1"></i> <?= count($questions) ?> Questions
                                </span>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-light text-dark border p-2">
                                    <i class="bi bi-clock me-1"></i> 
                                    <?= $quiz_info['has_time_limit'] ? $quiz_info['time_limit_minutes'] . " Minutes" : "No Time Limit" ?>
                                </span>
                            </div>
                        </div>

                        <div class="alert alert-warning text-start small">
                            <strong><i class="bi bi-exclamation-triangle me-1"></i> Instructions:</strong>
                            <ul class="mb-0 mt-1">
                                <li>The timer starts immediately after you click Start.</li>
                                <li>You can navigate between questions freely.</li>
                                <li>Do not refresh the page, or your progress may be lost.</li>
                                <li>The exam submits automatically when time runs out.</li>
                            </ul>
                        </div>

                        <button onclick="startExam()" class="btn btn-primary btn-lg px-5 mt-3">
                            Start Exam <i class="bi bi-play-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="quizInterface" class="row g-4">
            
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Question <span id="qNum">1</span> of <?= count($questions) ?></span>
                            <span class="badge bg-success bg-opacity-10 text-success" id="qPoints">1 Point</span>
                        </div>
                        <div class="progress mt-2" style="height: 4px;">
                            <div id="progressBar" class="progress-bar" style="width: 0%"></div>
                        </div>
                    </div>
                    
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="card-title fw-bold mb-4" id="qText">Loading...</h5>
                        
                        <div id="optionsContainer" class="d-grid gap-3 mb-4">
                            </div>

                        <div class="mt-auto d-flex justify-content-between">
                            <button id="btnPrev" onclick="navigate(-1)" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left me-2"></i> Previous
                            </button>
                            <button id="btnNext" onclick="navigate(1)" class="btn btn-primary px-4">
                                Next <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Question Palette</h6>
                        <div class="d-flex flex-wrap gap-2" id="paletteContainer">
                            </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-between small text-muted mb-3">
                            <span><i class="bi bi-circle-fill text-primary"></i> Current</span>
                            <span><i class="bi bi-circle-fill text-success"></i> Solved</span>
                            <span><i class="bi bi-circle-fill text-secondary opacity-25"></i> Pending</span>
                        </div>

                        <button onclick="confirmSubmit()" class="btn btn-danger w-100 py-2 fw-bold">
                            Finish Exam
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <input type="hidden" id="quizId" value="<?= $quiz_id ?>">
    <input type="hidden" id="timeLimit" value="<?= $quiz_info['has_time_limit'] ? $quiz_info['time_limit_minutes'] : 0 ?>">

    <?php include ROOT_PATH . "file/js_file.php"; ?>

<script>
    // --- DATA & STATE ---
    const questions = <?= json_encode($questions) ?>;
    const quizId = document.getElementById('quizId').value;
    const timeLimitMins = parseFloat(document.getElementById('timeLimit').value);
    
    let currentQIndex = 0;
    let userAnswers = {}; // { question_id: option_id }
    let timerInterval;
    let timeRemaining = timeLimitMins * 60; // Seconds
    let timeTaken = 0;

    // --- INITIALIZATION ---
    
    function startExam() {
        document.getElementById('startScreen').style.display = 'none';
        document.getElementById('quizInterface').style.display = 'flex'; // Restore flex layout
        
        // Render Palette
        const palette = document.getElementById('paletteContainer');
        questions.forEach((q, index) => {
            const btn = document.createElement('button');
            btn.className = `btn btn-outline-secondary palette-btn ${index === 0 ? 'active' : ''}`;
            btn.innerText = index + 1;
            btn.onclick = () => jumpToQuestion(index);
            btn.id = `palette-${index}`;
            palette.appendChild(btn);
        });

        renderQuestion();
        startTimer();
    }

    // --- CORE LOGIC ---

    function renderQuestion() {
        const q = questions[currentQIndex];
        
        // Update Header Info
        document.getElementById('qNum').innerText = currentQIndex + 1;
        document.getElementById('qPoints').innerText = q.points + (q.points > 1 ? ' Points' : ' Point');
        document.getElementById('qText').innerText = q.text;
        
        // Update Progress Bar
        const progress = ((currentQIndex + 1) / questions.length) * 100;
        document.getElementById('progressBar').style.width = `${progress}%`;

        // Render Options
        const container = document.getElementById('optionsContainer');
        container.innerHTML = '';

        q.options.forEach(opt => {
            const isSelected = userAnswers[q.id] == opt.id;
            
            const div = document.createElement('div');
            div.className = `card option-card p-3 ${isSelected ? 'selected' : ''}`;
            div.onclick = () => selectOption(q.id, opt.id);
            
            div.innerHTML = `
                <div class="d-flex align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="q_${q.id}" 
                            ${isSelected ? 'checked' : ''}>
                    </div>
                    <div class="ms-2">${opt.text}</div>
                </div>
            `;
            container.appendChild(div);
        });

        // Update Buttons state
        document.getElementById('btnPrev').disabled = (currentQIndex === 0);
        const nextBtn = document.getElementById('btnNext');
        if (currentQIndex === questions.length - 1) {
            nextBtn.innerHTML = 'Finish <i class="bi bi-check-lg ms-2"></i>';
            nextBtn.onclick = confirmSubmit;
            nextBtn.classList.remove('btn-primary');
            nextBtn.classList.add('btn-success');
        } else {
            nextBtn.innerHTML = 'Next <i class="bi bi-arrow-right ms-2"></i>';
            nextBtn.onclick = () => navigate(1);
            nextBtn.classList.add('btn-primary');
            nextBtn.classList.remove('btn-success');
        }

        updatePalette();
    }

    function selectOption(qId, optId) {
        userAnswers[qId] = optId;
        renderQuestion(); // Re-render to show styling
    }

    function navigate(direction) {
        currentQIndex += direction;
        renderQuestion();
    }

    function jumpToQuestion(index) {
        currentQIndex = index;
        renderQuestion();
    }

    function updatePalette() {
        questions.forEach((q, index) => {
            const btn = document.getElementById(`palette-${index}`);
            btn.classList.remove('btn-primary', 'btn-success', 'btn-outline-secondary');
            
            if (index === currentQIndex) {
                btn.classList.add('btn-primary'); // Current Question
            } else if (userAnswers[q.id]) {
                btn.classList.add('btn-success'); // Answered
            } else {
                btn.classList.add('btn-outline-secondary'); // Pending
            }
        });
    }

    // --- TIMER ---

    function startTimer() {
        const display = document.getElementById('timerDisplay');
        const hasLimit = timeLimitMins > 0;

        timerInterval = setInterval(() => {
            timeTaken++;
            
            if (hasLimit) {
                timeRemaining--;
                if (timeRemaining <= 0) {
                    clearInterval(timerInterval);
                    submitExam(true); // Force submit
                }
            }

            // Format Time
            const t = hasLimit ? timeRemaining : timeTaken;
            const m = Math.floor(t / 60).toString().padStart(2, '0');
            const s = (t % 60).toString().padStart(2, '0');
            
            display.innerHTML = `<i class="bi bi-stopwatch"></i> ${m}:${s}`;
            if(hasLimit && timeRemaining < 60) display.classList.add('blink'); // CSS animation optional

        }, 1000);
    }

    // --- SUBMISSION ---

    function confirmSubmit() {
        const answeredCount = Object.keys(userAnswers).length;
        const total = questions.length;
        
        if (confirm(`You have answered ${answeredCount} out of ${total} questions.\nAre you sure you want to finish?`)) {
            submitExam(false);
        }
    }

    function submitExam(forced) {
        clearInterval(timerInterval);
        
        // Show Loading Overlay or Change Text
        const btns = document.querySelectorAll('button');
        btns.forEach(b => b.disabled = true);

        if(forced) alert("Time is up! Submitting your exam automatically.");

        const payload = {
            quiz_id: quizId,
            answers: userAnswers,
            time_taken: timeTaken
        };

        fetch('<?= $api_url ?>/algo/submit_quiz.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                // Redirect to the new result page with the ID
                window.location.href = 'quiz_result.php?id=' + data.result_id;
            } else {
                alert("Error submitting quiz: " + data.message);
                btns.forEach(b => b.disabled = false); // Re-enable on failure
            }
        })
        .catch(err => {
            console.error(err);
            alert("Network error occurred.");
        });
    }

</script>
</body>
</html>