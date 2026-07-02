<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Система тестирования</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 14px;
            max-width: 560px;
            margin: 40px auto;
            padding: 0 20px;
            color: #000;
        }
        h3 { font-size: 15px; margin-bottom: 8px; }
        #name-screen { text-align: center; margin-top: 80px; }
        #name-screen h2 { font-size: 18px; margin-bottom: 20px; }
        #name-screen input {
            padding: 5px 8px;
            font-size: 14px;
            border: 1px solid #999;
            width: 220px;
        }
        #name-screen button {
            padding: 5px 14px;
            font-size: 14px;
            margin-left: 8px;
            cursor: pointer;
        }
        #quiz { display: none; }
        .question-box {
            border: 1px solid #aaa;
            background: #ececec;
            padding: 12px 14px;
            margin: 8px 0 10px 0;
        }
        .question-box p { margin: 0 0 10px 0; font-weight: normal; }
        .option-item { margin: 4px 0; }
        .option-item label { cursor: pointer; }
        .option-item input[type="checkbox"] { margin-right: 6px; }
        #answer-btn {
            padding: 3px 14px;
            font-size: 13px;
            cursor: pointer;
            margin-top: 2px;
        }
        #answer-btn:disabled { opacity: 0.5; cursor: default; }
        #timer { margin-top: 8px; font-size: 13px; }
        #feedback { margin-top: 6px; font-size: 13px; min-height: 18px; }
    </style>
</head>
<body>

<div id="name-screen">
    <h2>Система тестирования</h2>
    <p>Введите ваше имя для начала теста:</p>
    <input type="text" id="user-name" placeholder="Ваше имя" maxlength="50" />
    <button id="start-btn">Начать тест</button>
</div>

<div id="quiz">
    <h3 id="question-header"></h3>
    <div class="question-box">
        <p id="question-text"></p>
        <div id="options-list"></div>
    </div>
    <button id="answer-btn">Ответить</button>
    <p id="timer"></p>
    <p id="feedback"></p>
</div>

<script>
$(function () {
    var currentQ = 0;
    var totalQ = 12;
    var score = 0;
    var userName = '';
    var timerInterval = null;
    var timeLeft = 0;
    var answered = false;

    $('#start-btn').on('click', function () {
        userName = $.trim($('#user-name').val());
        if (!userName) {
            alert('Пожалуйста, введите ваше имя.');
            return;
        }
        $('#name-screen').hide();
        $('#quiz').show();
        loadQuestion(0);
    });

    $('#user-name').on('keypress', function (e) {
        if (e.which === 13) $('#start-btn').trigger('click');
    });

    function loadQuestion(n) {
        answered = false;
        clearTimer();
        $('#feedback').text('');
        $('#answer-btn').prop('disabled', false);

        $.ajax({
            url: 'get_question.php',
            method: 'GET',
            data: { n: n },
            dataType: 'json',
            success: function (q) {
                if (q.done) {
                    showResult();
                    return;
                }
                totalQ = q.total || totalQ;
                $('#question-header').text('Вопрос №' + (n + 1) + ' из ' + totalQ);
                $('#question-text').text(q.text);

                var html = '';
                $.each(q.options, function (i, opt) {
                    html += '<div class="option-item">'
                        + '<label><input type="checkbox" value="' + i + '"> ' + opt + '</label>'
                        + '</div>';
                });
                $('#options-list').html(html);
                startTimer();
            },
            error: function () {
                $('#feedback').text('Ошибка загрузки вопроса.');
            }
        });
    }

    function startTimer() {
        timeLeft = 10;
        updateTimerDisplay();
        timerInterval = setInterval(function () {
            timeLeft--;
            updateTimerDisplay();
            if (timeLeft <= 0) {
                submitAnswer();
            }
        }, 1000);
    }

    function updateTimerDisplay() {
        $('#timer').text('Осталось: ' + timeLeft + ' секунд');
    }

    function clearTimer() {
        if (timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
    }

    $('#answer-btn').on('click', function () {
        if (!answered) submitAnswer();
    });

    function submitAnswer() {
        if (answered) return;
        answered = true;
        clearTimer();
        $('#answer-btn').prop('disabled', true);
        $('#timer').text('');

        var selected = [];
        $('#options-list input[type="checkbox"]:checked').each(function () {
            selected.push(parseInt($(this).val(), 10));
        });

        $.ajax({
            url: 'submit_answer.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ question_index: currentQ, selected: selected }),
            dataType: 'json',
            success: function (res) {
                if (res.correct) {
                    score++;
                    $('#feedback').css('color', 'green').text('Правильно!');
                } else {
                    $('#feedback').css('color', 'red').text('Неверно.');
                }
                currentQ++;
                setTimeout(function () {
                    if (currentQ >= totalQ) {
                        showResult();
                    } else {
                        loadQuestion(currentQ);
                    }
                }, 800);
            },
            error: function () {
                currentQ++;
                if (currentQ >= totalQ) {
                    showResult();
                } else {
                    loadQuestion(currentQ);
                }
            }
        });
    }

    function showResult() {
        $('#quiz').hide();
        alert('Поздравляем, ' + userName + '! Тест сдан на ' + score + ' из ' + totalQ);
    }
});
</script>
</body>
</html>
