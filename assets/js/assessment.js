document.addEventListener('DOMContentLoaded', () => {
    let currentStep = 1;
    let totalSteps = 3; // Will be 4 if Graduate
    
    const steps = document.querySelectorAll('.step');
    const progressBar = document.getElementById('progress-bar');
    const classLevelSelect = document.getElementById('class_level');
    const twelfthSection = document.getElementById('twelfth-section');
    const streamSelect = document.getElementById('stream');
    
    // Aptitude Questions Data (10 Questions)
    const questions = [
        { id: 'q1', type: 'tech', q: 'How interested are you in learning how computers and software work?', options: ['Very Interested', 'Somewhat Interested', 'Neutral', 'Not Interested'] },
        { id: 'q2', type: 'business', q: 'Do you enjoy leading teams and organizing events?', options: ['Always', 'Sometimes', 'Rarely', 'Never'] },
        { id: 'q3', type: 'science', q: 'How often do you read about new scientific discoveries or medical advancements?', options: ['Daily', 'Weekly', 'Rarely', 'Never'] },
        { id: 'q4', type: 'tech', q: 'When faced with a complex puzzle, how do you approach it?', options: ['Look for patterns/logic', 'Try random things', 'Ask for help', 'Give up'] },
        { id: 'q5', type: 'business', q: 'Are you comfortable taking calculated financial risks?', options: ['Very comfortable', 'Somewhat', 'Not really', 'Absolutely not'] },
        { id: 'q6', type: 'science', q: 'How much do you enjoy subjects like Biology or Chemistry?', options: ['Love them', 'They are okay', 'Dislike them', 'Hate them'] },
        { id: 'q7', type: 'tech', q: 'Would you rather build a mobile app or write a story?', options: ['Build an app', 'Learn to build an app', 'Write a story', 'Neither'] },
        { id: 'q8', type: 'business', q: 'Do you follow stock markets or business news?', options: ['Regularly', 'Occasionally', 'Rarely', 'Never'] },
        { id: 'q9', type: 'science', q: 'Are you curious about how the human body works?', options: ['Extremely curious', 'Somewhat', 'Not really', 'Not at all'] },
        { id: 'q10', type: 'tech', q: 'How good are you with mathematics and logic?', options: ['Excellent', 'Good', 'Average', 'Poor'] },
    ];

    // Render Questions
    const questionsContainer = document.getElementById('aptitude-questions-container');
    questions.forEach((question, index) => {
        let html = `<div class="question-card">
            <h4>Q${index + 1}: ${question.q}</h4>
            <div class="options">`;
        question.options.forEach((opt, i) => {
            // Assign weight: 1st option = 4pts, 4th = 1pt
            let weight = 4 - i;
            html += `<label><input type="radio" name="${question.id}" value="${question.type}_${weight}" required> ${opt}</label>`;
        });
        html += `</div></div>`;
        questionsContainer.innerHTML += html;
    });

    // Handle Class Level change
    classLevelSelect.addEventListener('change', (e) => {
        if (e.target.value === '12th' || e.target.value === 'Graduate') {
            twelfthSection.classList.remove('hidden');
        } else {
            twelfthSection.classList.add('hidden');
        }

        if (e.target.value === 'Graduate') {
            totalSteps = 4;
            // Change Step 3 next button to regular next
            document.querySelector('#step-3 .next-btn').textContent = 'Next';
            document.querySelector('#step-3 .next-btn').id = '';
        } else {
            totalSteps = 3;
            // Change Step 3 next button to submit
            document.querySelector('#step-3 .next-btn').textContent = 'Submit Assessment';
            document.querySelector('#step-3 .next-btn').id = 'final-submit';
        }
        updateProgress();
    });

    // Handle Stream change
    streamSelect.addEventListener('change', (e) => {
        document.getElementById('pcm-marks').classList.add('hidden');
        document.getElementById('pcb-marks').classList.add('hidden');
        document.getElementById('commerce-marks').classList.add('hidden');
        document.getElementById('arts-marks').classList.add('hidden');

        if (e.target.value === 'Science-PCM') document.getElementById('pcm-marks').classList.remove('hidden');
        if (e.target.value === 'Science-PCB') document.getElementById('pcb-marks').classList.remove('hidden');
        if (e.target.value === 'Commerce') document.getElementById('commerce-marks').classList.remove('hidden');
        if (e.target.value === 'Arts') document.getElementById('arts-marks').classList.remove('hidden');
    });

    function updateProgress() {
        const percent = ((currentStep - 1) / (totalSteps - 1)) * 100;
        progressBar.style.width = percent + '%';
    }

    function showStep(step) {
        steps.forEach(s => s.classList.remove('active'));
        document.getElementById(`step-${step}`).classList.add('active');
        updateProgress();
    }

    // Navigation Buttons
    document.querySelectorAll('.next-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            // Basic validation
            const currentStepDiv = document.getElementById(`step-${currentStep}`);
            const inputs = currentStepDiv.querySelectorAll('input[required], select[required]');
            let valid = true;
            inputs.forEach(input => {
                if (!input.value) valid = false;
            });
            
            // Radio button validation for step 3
            if(currentStep === 3) {
                const radios = currentStepDiv.querySelectorAll('input[type="radio"]:checked');
                if(radios.length < 10) valid = false;
            }

            if (!valid) {
                alert('Please fill all required fields before proceeding.');
                return;
            }

            if (e.target.id === 'final-submit' || (currentStep === totalSteps)) {
                submitAssessment();
            } else {
                currentStep++;
                showStep(currentStep);
            }
        });
    });

    document.querySelectorAll('.prev-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            currentStep--;
            showStep(currentStep);
        });
    });

    // Submit via AJAX
    function submitAssessment() {
        const form = document.getElementById('assessment-form');
        const formData = new FormData(form);

        // Hide steps, show loader
        steps.forEach(s => s.classList.add('hidden'));
        document.getElementById('loader').classList.remove('hidden');

        fetch('endpoints/process_assessment.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'profile.php';
            } else {
                alert('Error processing assessment. Please try again.');
                window.location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('A network error occurred.');
            window.location.reload();
        });
    }
});
