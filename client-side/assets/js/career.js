/**
 * Career Page Logic - Upgraded
 */

document.addEventListener('DOMContentLoaded', () => {

    // -- Elements --
    const elements = {
        grid: document.getElementById('pathways-grid'),
        tabs: document.querySelectorAll('.tab-btn'),
        detailSection: document.getElementById('pathway-detail'),
        closeDetailBtn: document.getElementById('close-detail'),

        // Detail Dynamic Elements
        dTitle: document.getElementById('d-title'),
        dIcon: document.getElementById('d-icon'),
        dDesc: document.getElementById('d-desc'),
        dLevel: document.getElementById('d-level'),
        dTime: document.getElementById('d-time'),
        dSalary: document.getElementById('d-salary'),
        dDemand: document.getElementById('d-demand'),
        dOutcomes: document.getElementById('d-outcomes'),
        dTools: document.getElementById('d-tools'),
        roadmapSteps: document.getElementById('roadmap-steps'),
        startBtn: document.getElementById('start-path-btn')
    };

    let allPathways = [];

    // -- Fetch Data --
    fetch('../data/pathways.json')
        .then(res => res.json())
        .then(data => {
            allPathways = data;
            renderGrid('all'); // Initial Render
        })
        .catch(err => console.error('Data Load Error:', err));


    // -- Filtering Logic --
    elements.tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            // Remove active class from all
            elements.tabs.forEach(t => t.classList.remove('active'));
            // Add to click
            tab.classList.add('active');

            const category = tab.getAttribute('data-filter');
            renderGrid(category);
        });
    });

    function renderGrid(filter) {
        elements.grid.innerHTML = '';

        let filteredData = allPathways;
        if (filter !== 'all') {
            filteredData = allPathways.filter(p => p.category === filter);
        }

        if (filteredData.length === 0) {
            elements.grid.innerHTML = '<p class="text-center" style="grid-column:1/-1;">No pathways found in this category.</p>';
            return;
        }

        filteredData.forEach(pathway => {
            const card = document.createElement('div');
            card.className = 'pathway-card'; // Styling handled in CSS
            // Reusing basic structure but upgraded visuals via CSS
            card.innerHTML = `
                <div style="padding: 2rem; display: flex; flex-direction: column; height: 100%;">
                    <div class="p-icon"><i class="bi ${pathway.icon}"></i></div>
                    <h3>${pathway.title}</h3>
                    <p style="flex-grow: 1; margin-bottom: 1rem;">${pathway.short_desc}</p>
                    
                    <div class="card-meta-row" style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
                         <span class="meta-badge"><i class="bi bi-bar-chart"></i> ${pathway.level.split('→')[0].trim()}</span>
                         <span class="meta-badge"><i class="bi bi-clock"></i> ${pathway.time}</span>
                    </div>

                    <button class="btn btn-outline btn-sm" style="width:100%; border-color:#eee; color:#FF6B00; margin-top:auto;">Start Pathway</button>
                </div>
            `;

            // Interaction
            card.addEventListener('click', () => openDetail(pathway));
            elements.grid.appendChild(card);
        });
    }

    // -- Detail View Logic --
    function openDetail(pathway) {
        elements.dTitle.textContent = pathway.title;
        elements.dIcon.innerHTML = `<i class="bi ${pathway.icon}"></i>`;
        elements.dDesc.textContent = pathway.long_desc;
        elements.dLevel.textContent = pathway.level;
        elements.dTime.textContent = pathway.time;

        // New Fields
        if (elements.dSalary) elements.dSalary.textContent = pathway.salary_range || 'N/A';
        if (elements.dDemand) elements.dDemand.textContent = pathway.job_demand || 'Stable';

        // Lists
        elements.dOutcomes.innerHTML = pathway.outcomes.map(o => `<li>${o}</li>`).join('');
        elements.dTools.innerHTML = pathway.tools.map(t => `<span class="tool-badge">${t}</span>`).join('');

        // Roadmap
        renderRoadmap(pathway.stages);

        // Show
        elements.detailSection.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function renderRoadmap(stages) {
        elements.roadmapSteps.innerHTML = '';
        stages.forEach((stage, idx) => {
            // Horizontal or simple list for details
            const div = document.createElement('div');
            div.className = 'roadmap-stage';
            div.innerHTML = `
                 <div class="stage-header">
                    <span>${idx + 1}. ${stage.title}</span>
                    <span class="stage-duration">${stage.duration}</span>
                </div>
                <!-- Simple list for now -->
                <div class="stage-courses" style="padding:1rem;">
                    ${stage.courses.map(c => `<div style="margin-bottom:0.5rem; font-size:0.9rem;">• ${c.title}</div>`).join('')}
                </div>
            `;
            elements.roadmapSteps.appendChild(div);
        });
    }

    elements.closeDetailBtn.addEventListener('click', () => {
        elements.detailSection.classList.add('hidden');
        document.body.style.overflow = '';
    });


    // -- FAQ Toggle Logic --
    const faqToggles = document.querySelectorAll('.faq-toggle');
    faqToggles.forEach(toggle => {
        toggle.addEventListener('click', () => {
            toggle.classList.toggle('active');
            const content = toggle.nextElementSibling;
            if (toggle.classList.contains('active')) {
                content.style.maxHeight = content.scrollHeight + "px";
            } else {
                content.style.maxHeight = null;
            }
        });
    });

});
