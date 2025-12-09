<?php 
    include '../../../config.php';
    include '../../../route.php';
    admin_token_check($page_url);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Quiz</title>
<?php include ROOT_PATH . "file/css_file.php"; ?>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 col-lg-2 bg-light p-0 vh-100">
            <?php include ROOT_PATH . "comp/DashboardSidebar.php"; ?>
        </div>

        <div class="col-md-9 col-lg-10 p-4">

            <nav class="d-flex justify-content-between align-items-center mb-3">
                <h4>Create Quiz</h4>
            </nav>

            <div class="card shadow-sm">
                <div class="card-body">

                    <h5 class="card-title mb-3">
                        <i class="bi bi-ui-checks"></i> Create New Quiz
                    </h5>

                    <form id="quizForm">

                        <!-- Quiz Name -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-card-text"></i> Quiz Name
                            </label>
                            <input type="text" class="form-control" name="quiz_name" required>
                        </div>

                        <!-- Subject -->
                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-book"></i> Select Subject</label>
                            <select id="subjectSelect" class="form-select big-select" name="subject_id" required>
                                <option value="">-- Select Subject --</option>
                            </select>
                        </div>

                        <!-- Global: Point Per Question -->
                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-star"></i> Point Per Question</label>
                            <input type="number" class="form-control" name="point_per_qus" value="1" min="1" required>
                        </div>

                        <!-- Enable Time Limit -->
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="timeLimitSwitch">
                            <label class="form-check-label fw-bold" for="timeLimitSwitch">
                                <i class="bi bi-alarm"></i> Enable Time Limit
                            </label>
                        </div>

                        <!-- Time Duration -->
                        <div class="mb-3 d-none" id="timeDurationBox">
                            <label class="form-label fw-bold"><i class="bi bi-stopwatch"></i> Duration (Minutes)</label>
                            <input type="number" class="form-control" name="duration" value="5" min="1">
                        </div>

                        <hr>

                        <!-- QUESTIONS -->
                        <div id="questionsContainer"></div>

                        <!-- ADD QUESTION -->
                        <div class="text-center mt-4">
                            <button type="button" class="btn btn-dark" id="addQuestionBtn">
                                <i class="bi bi-plus-circle"></i> Add Question
                            </button>
                        </div>

                        <div class="text-end mt-3">
                            <button class="btn btn-primary">
                                <i class="bi bi-cloud-upload"></i> Save Quiz
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include ROOT_PATH . "file/js_file.php"; ?>

<style>
    .big-select { padding: 12px !important; font-size: 16px; border-radius: 10px; }
    .question-box { border: 1px solid #ddd; background: #fafafa; border-radius: 12px; padding: 15px; margin-bottom: 15px; }
    .option-input { border-radius: 8px; padding: 8px; }
</style>

<script>
    const API = {
        ADD: "<?php echo $api_url ?>/create/add_quize.php",
        SUBJECTS: "<?php echo $api_url ?>/get/get_subjects.php",
    };

    /* Load Subjects */
    async function loadSubjects(selectId) {
        let res = await fetch(API.SUBJECTS);
        let data = await res.json();

        let html = `<option value="">-- Select Subject --</option>`;
        html += data.data.map(s => `<option value="${s.id}">${s.subject_name}</option>`).join("");

        document.getElementById(selectId).innerHTML = html;
    }
    loadSubjects("subjectSelect");

    let qCount = 0;

    /* Re-number questions after deleting */
    function renumberQuestions() {
        const boxes = document.querySelectorAll(".question-box");
        let num = 1;

        boxes.forEach(box => {
            box.querySelector(".q-title").innerHTML = `<i class='bi bi-question-circle'></i> Question ${num}`;
            num++;
        });
    }

    /* Add Question */
    document.getElementById("addQuestionBtn").addEventListener("click", () => {
        qCount++;

        const box = document.createElement("div");
        box.className = "question-box";
        box.id = "question_" + qCount;

        box.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="q-title"><i class="bi bi-question-circle"></i> Question ${qCount}</h6>
                <button type="button" class="btn btn-danger btn-sm mb-2" onclick="removeQuestion(${qCount})">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </div>

            <textarea class="form-control mb-3" name="qus_${qCount}" placeholder="Enter question..." required></textarea>

            <div id="options_${qCount}"></div>

            <button type="button" class="btn btn-outline-dark btn-sm mt-2" onclick="addOption(${qCount})">
                <i class="bi bi-plus"></i> Add Option
            </button>
        `;

        document.getElementById("questionsContainer").appendChild(box);
    });

    /* Add Option (only 1 correct answer - radio) */
    function addOption(qID) {
        const opt = document.createElement("div");
        opt.className = "d-flex align-items-center mb-2";

        opt.innerHTML = `
            <button type="button" class="btn btn-sm btn-danger me-2"
                onclick="this.parentNode.remove(); updateRadioValues(${qID})">
                <i class="bi bi-x-circle"></i>
            </button>      

            <input type="text" class="form-control option-input" 
                name="option_${qID}[]" placeholder="Option text" required>

            <input type="radio" class="form-check-input ms-2 correct-option"
                name="correct_${qID}" value="">
        `;

        document.getElementById("options_" + qID).appendChild(opt);
        updateRadioValues(qID);
    }

    /* Update radio values to match option index */
    function updateRadioValues(qID) {
        let radios = document.querySelectorAll(`#options_${qID} .correct-option`);
        radios.forEach((radio, index) => {
            radio.value = index;
        });
    }

    /* Remove question */
    function removeQuestion(id) {
        document.getElementById("question_" + id).remove();
        renumberQuestions();
    }

    /* Time limit toggle */
    document.getElementById("timeLimitSwitch").addEventListener("change", function () {
        document.getElementById("timeDurationBox").classList.toggle("d-none", !this.checked);
    });

    /* Submit Form */
    document.getElementById("quizForm").addEventListener("submit", async function (e) {
        e.preventDefault();

        let form = new FormData();

        form.append("quiz_name", document.querySelector("[name='quiz_name']").value);
        form.append("subject_id", document.querySelector("[name='subject_id']").value);
        form.append("point_per_qus", document.querySelector("[name='point_per_qus']").value);

        let timeEnabled = document.getElementById("timeLimitSwitch").checked ? 1 : 0;
        form.append("has_time_limit", timeEnabled);

        if (timeEnabled) {
            form.append("duration", document.querySelector("[name='duration']").value);
        }

        let qBoxes = document.querySelectorAll(".question-box");
        let qIndex = 1;

        qBoxes.forEach(box => {
            form.append(`questions[${qIndex}][text]`, box.querySelector("textarea").value);

            let optionInputs = box.querySelectorAll("input[type='text']");
            optionInputs.forEach((opt, i) => {
                form.append(`questions[${qIndex}][options][${i}]`, opt.value);
            });

            let correct = box.querySelector(`input[name='correct_${qIndex}']:checked`);
            if (correct) {
                form.append(`questions[${qIndex}][correct]`, correct.value);
            }

            qIndex++;
        });

        let response = await fetch(API.ADD, { method: "POST", body: form });
        let result = await response.text();

        console.log(result);
        alert("Server Response:\n\n" + result);
    });
</script>

</body>
</html>
