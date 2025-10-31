// Career Quiz Logic
const questions = [
    {
        q: "What type of work environment energizes you?",
        opts: [
            { text: "Modern office with collaborative spaces", points: { tech: 3, business: 2 } },
            { text: "Remote work with flexible schedule", points: { tech: 3, creative: 2 } },
            { text: "Healthcare facility helping people", points: { healthcare: 4, education: 2 } },
            { text: "Workshop or lab with hands-on work", points: { engineering: 4, science: 2 } }
        ]
    },
    {
        q: "Which activity do you enjoy most?",
        opts: [
            { text: "Building apps or coding projects", points: { tech: 4, engineering: 1 } },
            { text: "Creating art, designs, or content", points: { creative: 4, marketing: 1 } },
            { text: "Volunteering or teaching others", points: { education: 3, healthcare: 2 } },
            { text: "Analyzing data or solving puzzles", points: { science: 3, tech: 2, business: 1 } }
        ]
    },
    {
        q: "What's your strongest skill?",
        opts: [
            { text: "Problem-solving and logical thinking", points: { tech: 3, science: 2, engineering: 2 } },
            { text: "Creativity and design", points: { creative: 4, marketing: 2 } },
            { text: "Communication and empathy", points: { education: 3, healthcare: 2, business: 1 } },
            { text: "Leadership and organization", points: { business: 4, management: 2 } }
        ]
    },
    {
        q: "How do you prefer to work on projects?",
        opts: [
            { text: "Independently with full autonomy", points: { tech: 2, creative: 3, science: 2 } },
            { text: "In small collaborative teams", points: { tech: 2, business: 2, engineering: 2 } },
            { text: "Leading large teams", points: { business: 4, management: 3 } },
            { text: "One-on-one interactions", points: { healthcare: 3, education: 3 } }
        ]
    },
    {
        q: "What motivates you most in your career?",
        opts: [
            { text: "Innovation and creating new things", points: { tech: 3, creative: 3, engineering: 2 } },
            { text: "Helping people and making impact", points: { healthcare: 4, education: 3 } },
            { text: "Financial success and stability", points: { business: 4, tech: 2 } },
            { text: "Knowledge and continuous learning", points: { science: 4, education: 2 } }
        ]
    },
    {
        q: "Which subject fascinates you most?",
        opts: [
            { text: "Computer Science & Technology", points: { tech: 4, engineering: 1 } },
            { text: "Arts, Design & Literature", points: { creative: 4, marketing: 1 } },
            { text: "Biology, Medicine & Psychology", points: { healthcare: 4, science: 2 } },
            { text: "Mathematics & Physics", points: { science: 3, engineering: 3, tech: 1 } }
        ]
    },
    {
        q: "What's your ideal work pace?",
        opts: [
            { text: "Fast-paced with constant deadlines", points: { tech: 2, business: 3, marketing: 2 } },
            { text: "Steady and predictable routine", points: { healthcare: 2, education: 2, science: 2 } },
            { text: "Flexible with creative freedom", points: { creative: 4, tech: 1 } },
            { text: "Project-based with variety", points: { engineering: 2, business: 2, creative: 2 } }
        ]
    },
    {
        q: "Which task sounds most appealing?",
        opts: [
            { text: "Developing software solutions", points: { tech: 4 } },
            { text: "Creating marketing campaigns", points: { marketing: 4, creative: 2 } },
            { text: "Conducting research studies", points: { science: 4, healthcare: 1 } },
            { text: "Managing teams and budgets", points: { business: 4, management: 2 } }
        ]
    },
    {
        q: "What's most important in your career?",
        opts: [
            { text: "Job security and benefits", points: { healthcare: 2, education: 2, business: 1 } },
            { text: "Work-life balance", points: { tech: 2, creative: 2, education: 1 } },
            { text: "Career growth opportunities", points: { business: 3, tech: 2, management: 2 } },
            { text: "Making a difference", points: { healthcare: 4, education: 3 } }
        ]
    },
    {
        q: "How do you handle complex challenges?",
        opts: [
            { text: "Systematic analysis and planning", points: { science: 3, engineering: 2, tech: 2 } },
            { text: "Creative brainstorming", points: { creative: 4, marketing: 2 } },
            { text: "Collaborative problem-solving", points: { business: 2, healthcare: 2, education: 2 } },
            { text: "Research and experimentation", points: { science: 4, tech: 2 } }
        ]
    },
    {
        q: "What type of recognition do you value?",
        opts: [
            { text: "Public recognition and awards", points: { creative: 2, marketing: 2, business: 2 } },
            { text: "Financial bonuses", points: { business: 3, tech: 2 } },
            { text: "Personal satisfaction from helping", points: { healthcare: 4, education: 3 } },
            { text: "Professional respect from peers", points: { science: 3, tech: 2, engineering: 2 } }
        ]
    },
    {
        q: "Which work outcome excites you most?",
        opts: [
            { text: "Building something tangible", points: { engineering: 4, tech: 3 } },
            { text: "Influencing people's decisions", points: { marketing: 4, business: 2 } },
            { text: "Discovering new knowledge", points: { science: 4, healthcare: 1 } },
            { text: "Seeing people grow and succeed", points: { education: 4, healthcare: 2 } }
        ]
    }
];

const careers = {
    tech: { name: "Software Developer / Engineer", desc: "Design and build software applications", skills: "Programming, problem-solving, teamwork" },
    creative: { name: "Graphic Designer / Creative Director", desc: "Create visual content and lead creative projects", skills: "Design tools, creativity, communication" },
    healthcare: { name: "Healthcare Professional", desc: "Provide medical care and improve patient wellbeing", skills: "Medical knowledge, empathy, attention to detail" },
    science: { name: "Research Scientist / Analyst", desc: "Conduct research and analyze data", skills: "Scientific method, data analysis, critical thinking" },
    business: { name: "Business Manager / Consultant", desc: "Lead business operations and strategy", skills: "Leadership, strategic thinking, communication" },
    education: { name: "Teacher / Education Specialist", desc: "Educate and inspire students", skills: "Communication, patience, subject expertise" },
    engineering: { name: "Mechanical / Civil Engineer", desc: "Design and build physical systems", skills: "Mathematics, physics, project management" },
    marketing: { name: "Marketing Manager / Strategist", desc: "Develop marketing campaigns", skills: "Market research, creativity, analytics" },
    management: { name: "Project / Operations Manager", desc: "Oversee projects and operations", skills: "Organization, leadership, time management" }
};

let currentQ = 0;
let answers = [];

function startQuiz() {
    document.getElementById('welcome').style.display = 'none';
    document.getElementById('quiz').style.display = 'block';
    showQuestion();
}

function showQuestion() {
    const q = questions[currentQ];
    let html = `<div class="question"><h3>${q.q}</h3><div class="options">`;
    
    q.opts.forEach((opt, i) => {
        const selected = answers[currentQ] === i ? 'selected' : '';
        html += `<div class="option ${selected}" onclick="selectOption(${i})">${opt.text}</div>`;
    });
    
    html += '</div></div>';
    document.getElementById('question').innerHTML = html;
    document.getElementById('current').textContent = currentQ + 1;
    document.getElementById('progress').style.width = ((currentQ + 1) / 12 * 100) + '%';
    
    document.getElementById('prevBtn').disabled = currentQ === 0;
    document.getElementById('nextBtn').disabled = answers[currentQ] === undefined;
    document.getElementById('nextBtn').style.display = currentQ === 11 ? 'none' : 'block';
    document.getElementById('submitBtn').style.display = currentQ === 11 ? 'block' : 'none';
}

function selectOption(index) {
    answers[currentQ] = index;
    document.querySelectorAll('.option').forEach((el, i) => {
        el.classList.toggle('selected', i === index);
    });
    document.getElementById('nextBtn').disabled = false;
    document.getElementById('submitBtn').disabled = false;
}

function prevQuestion() {
    if (currentQ > 0) {
        currentQ--;
        showQuestion();
    }
}

function nextQuestion() {
    if (currentQ < 11) {
        currentQ++;
        showQuestion();
    }
}

function confirmSubmit() {
    const unanswered = [];
    for (let i = 0; i < 12; i++) {
        if (answers[i] === undefined) unanswered.push(i + 1);
    }
    if (unanswered.length > 0) {
        alert('Please answer all questions. Unanswered: ' + unanswered.join(', '));
        return;
    }
    document.getElementById('modal').style.display = 'flex';
}

function cancelSubmit() {
    document.getElementById('modal').style.display = 'none';
}

function submitQuiz() {
    document.getElementById('modal').style.display = 'none';
    
    // Calculate scores
    const scores = {};
    answers.forEach((ans, i) => {
        const pts = questions[i].opts[ans].points;
        for (let career in pts) {
            scores[career] = (scores[career] || 0) + pts[career];
        }
    });
    
    // Sort by score
    const sorted = Object.entries(scores).sort((a, b) => b[1] - a[1]).slice(0, 5);
    
    // Save to database
    fetch('save_quiz.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            top: careers[sorted[0][0]].name,
            second: sorted[1] ? careers[sorted[1][0]].name : null,
            third: sorted[2] ? careers[sorted[2][0]].name : null,
            score: sorted[0][1]
        })
    });
    
    // Show results
    showResults(sorted);
}

function showResults(sorted) {
    document.getElementById('quiz').style.display = 'none';
    document.getElementById('results').style.display = 'block';
    
    let html = '';
    sorted.forEach(([key, score], i) => {
        const c = careers[key];
        const pct = Math.round((score / 48) * 100);
        const badge = i === 0 ? '🏆' : i === 1 ? '🥈' : i === 2 ? '🥉' : '';
        const bg = i === 0 ? 'background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white;' : 'background: white; border: 2px solid var(--gray-200);';
        
        html += `
            <div style="${bg} padding: 1.5rem; border-radius: 12px; margin: 1rem 0;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <div style="font-size: 1.5rem;">${badge}</div>
                    <strong style="font-size: 1.5rem;">${pct}%</strong>
                </div>
                <h3 style="margin: 0.5rem 0;">${c.name}</h3>
                <p style="opacity: 0.9; margin: 0.5rem 0;">${c.desc}</p>
                <div style="font-size: 0.9rem; margin-top: 0.5rem; opacity: 0.8;"><strong>Skills:</strong> ${c.skills}</div>
            </div>
        `;
    });
    
    document.getElementById('resultsContent').innerHTML = html;
}
