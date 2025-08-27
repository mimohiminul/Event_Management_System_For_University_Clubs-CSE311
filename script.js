document.addEventListener('DOMContentLoaded', function() {
    
    // --- Card animation observer ---
    const observerOptions = { root: null, rootMargin: '0px', threshold: 0.1 };
    const observerCallback = (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    };
    const observer = new IntersectionObserver(observerCallback, observerOptions);
    const cardsToAnimate = document.querySelectorAll('.card, .fade-in-section');
    cardsToAnimate.forEach(card => {
        observer.observe(card);
    });

    // --- Live Search Functionality ---
    const searchInput = document.getElementById('searchInput');
    const recordsTable = document.getElementById('recordsTable');
    if (searchInput && recordsTable) {
        const tableRows = recordsTable.querySelector('tbody').getElementsByTagName('tr');
        searchInput.addEventListener('keyup', function() {
            const filter = searchInput.value.toLowerCase();
            for (let i = 0; i < tableRows.length; i++) {
                let row = tableRows[i];
                let rowText = row.textContent || row.innerText;
                if (rowText.toLowerCase().indexOf(filter) > -1) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            }
        });
    }

    // --- Homepage Hero Animation ---
     const heroContent = document.querySelector('.hero-content');
    if (heroContent) {
        setTimeout(() => {
            heroContent.classList.add('loaded');
        }, 100);
    }

    // --- Homepage Stats Counter ---
    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        const statsObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statNumbers = entry.target.querySelectorAll('.stat-number');
                    statNumbers.forEach(statNumber => {
                        const finalValue = parseInt(statNumber.textContent, 10);
                        statNumber.textContent = '0'; 
                        animateCountUp(statNumber, finalValue);
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        statsObserver.observe(statsSection);
    }
});

// --- Number Count-Up Function ---
function animateCountUp(element, finalValue) {
    let startValue = 0;
    const duration = 2000;
    const startTime = performance.now();
    function updateNumber(currentTime) {
        const elapsedTime = currentTime - startTime;
        if (elapsedTime < duration) {
            const progress = 1 - Math.pow(1 - (elapsedTime / duration), 3);
            const currentValue = Math.floor(progress * finalValue);
            element.textContent = currentValue;
            requestAnimationFrame(updateNumber);
        } else {
            element.textContent = finalValue;
        }
    }
    requestAnimationFrame(updateNumber);
}

// --- Function to populate the Advisor form for editing ---
function populateAdvisorForm(advisorData) {
    document.getElementById('advisor_id').value = advisorData.AdvisorID;
    document.getElementById('advisor_name').value = advisorData.Name;
    document.getElementById('advisor_email').value = advisorData.Email;
    document.getElementById('advisor_department').value = advisorData.Department;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// --- Function to populate the Student form for editing ---
function populateStudentForm(studentData) {
    document.getElementById('student_id').value = studentData.StudentID;
    document.getElementById('student_firstname').value = studentData.FirstName;
    document.getElementById('student_lastname').value = studentData.LastName;
    document.getElementById('student_dob').value = studentData.DateOfBirth;
    document.getElementById('student_email').value = studentData.Email;
    document.getElementById('student_department').value = studentData.Department;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// --- Function to populate the Club form for editing ---
function populateClubForm(clubData) {
    document.getElementById('club_id').value = clubData.ClubID;
    document.getElementById('club_name').value = clubData.ClubName;
    document.getElementById('club_description').value = clubData.Description;
    document.getElementById('club_foundedyear').value = clubData.FoundedYear;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// --- Function to populate the Venue form for editing ---
function populateVenueForm(venueData) {
    document.getElementById('venue_id').value = venueData.VenueID;
    document.getElementById('venue_name').value = venueData.VenueName;
    document.getElementById('venue_location').value = venueData.Location;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// --- Function to populate the Event form for editing ---
function populateEventForm(eventData) {
    document.getElementById('event_id').value = eventData.EventID;
    document.getElementById('event_name').value = eventData.EventName;
    document.getElementById('event_description').value = eventData.Description;
    document.getElementById('event_date').value = eventData.Date;
    document.getElementById('event_time').value = eventData.Time;
    document.getElementById('event_budget').value = eventData.Budget;
    document.getElementById('event_category').value = eventData.Category;
    document.getElementById('event_club_id').value = eventData.ClubID;
    document.getElementById('event_venue_id').value = eventData.VenueID;
    document.getElementById('event_club_id_manual').value = '';
    document.getElementById('event_venue_id_manual').value = '';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// --- Function to populate the Sponsor form for editing ---
function populateSponsorForm(sponsorData) {
    document.getElementById('sponsor_id').value = sponsorData.SponsorID;
    document.getElementById('sponsor_name').value = sponsorData.SponsorName;
    document.getElementById('sponsor_contactname').value = sponsorData.ContactName;
    document.getElementById('sponsor_phone').value = sponsorData.Phone;
    document.getElementById('sponsor_email').value = sponsorData.Email;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// --- Function to populate the Sponsorship form for editing ---
function populateSponsorshipForm(data) {
    const elements = {
        clubSelect: document.getElementById('cse_club_id'),
        clubManual: document.getElementById('cse_club_id_manual'),
        sponsorSelect: document.getElementById('cse_sponsor_id'),
        sponsorManual: document.getElementById('cse_sponsor_id_manual'),
        eventSelect: document.getElementById('cse_event_id'),
        eventManual: document.getElementById('cse_event_id_manual'),
        amountInput: document.getElementById('cse_amount'),
        clearBtn: document.getElementById('clearBtn')
    };
    elements.clubSelect.value = data.ClubID;
    elements.clubSelect.disabled = true;
    elements.clubManual.disabled = true;
    elements.sponsorSelect.value = data.SponsorID;
    elements.sponsorSelect.disabled = true;
    elements.sponsorManual.disabled = true;
    elements.eventSelect.value = data.EventID;
    elements.eventSelect.disabled = true;
    elements.eventManual.disabled = true;
    elements.amountInput.value = data.ContributionAmount;
    elements.clearBtn.style.display = 'inline-block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// --- Function to clear and re-enable the Sponsorship form ---
function clearSponsorshipForm() {
    const elements = {
        clubSelect: document.getElementById('cse_club_id'),
        clubManual: document.getElementById('cse_club_id_manual'),
        sponsorSelect: document.getElementById('cse_sponsor_id'),
        sponsorManual: document.getElementById('cse_sponsor_id_manual'),
        eventSelect: document.getElementById('cse_event_id'),
        eventManual: document.getElementById('cse_event_id_manual'),
        amountInput: document.getElementById('cse_amount'),
        clearBtn: document.getElementById('clearBtn')
    };
    for (const key in elements) {
        if (elements[key].tagName === 'SELECT') {
            elements[key].value = '';
        } else {
            elements[key].value = '';
        }
        elements[key].disabled = false;
    }
    elements.clearBtn.style.display = 'none';
}

// --- Function to populate the Supervision form for editing ---
function populateSupervisionForm(data) {
    const elements = {
        advisorSelect: document.getElementById('sup_advisor_id'),
        advisorManual: document.getElementById('sup_advisor_id_manual'),
        clubSelect: document.getElementById('sup_club_id'),
        clubManual: document.getElementById('sup_club_id_manual'),
        startDate: document.getElementById('sup_startdate'),
        endDate: document.getElementById('sup_enddate'),
        clearBtn: document.getElementById('clearBtn')
    };
    elements.advisorSelect.value = data.AdvisorID;
    elements.advisorSelect.disabled = true;
    elements.advisorManual.disabled = true;
    elements.clubSelect.value = data.ClubID;
    elements.clubSelect.disabled = true;
    elements.clubManual.disabled = true;
    elements.startDate.value = data.StartDate;
    elements.endDate.value = data.EndDate;
    elements.clearBtn.style.display = 'inline-block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// --- Function to clear the Supervision form ---
function clearSupervisionForm() {
    const elements = {
        advisorSelect: document.getElementById('sup_advisor_id'),
        advisorManual: document.getElementById('sup_advisor_id_manual'),
        clubSelect: document.getElementById('sup_club_id'),
        clubManual: document.getElementById('sup_club_id_manual'),
        startDate: document.getElementById('sup_startdate'),
        endDate: document.getElementById('sup_enddate'),
        clearBtn: document.getElementById('clearBtn')
    };
    for (const key in elements) {
        if(elements[key]) {
           elements[key].value = '';
           elements[key].disabled = false;
        }
    }
    elements.clearBtn.style.display = 'none';
}

// --- Function to populate the Event Member form for editing ---
function populateEventMemberForm(data) {
    document.getElementById('em_id').value = data.EventMemberID;
    document.getElementById('em_student_id').value = data.StudentID;
    document.getElementById('em_event_id').value = data.EventID;
    document.getElementById('em_role').value = data.Role;
    document.getElementById('em_joindate').value = data.JoinDate;
    document.getElementById('em_status').value = data.Status;
    document.getElementById('em_student_id_manual').value = '';
    document.getElementById('em_event_id_manual').value = '';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// --- Function to populate the Volunteer Task form for editing ---
function populateTaskForm(data) {
    document.getElementById('task_id').value = data.TaskID;
    document.getElementById('task_name').value = data.TaskName;
    document.getElementById('task_description').value = data.Description;
    document.getElementById('task_eventmember_id').value = data.EventMemberID;
    document.getElementById('task_eventmember_id_manual').value = '';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// --- NEW: Function to populate the Feedback form for editing ---
function populateFeedbackForm(data) {
    document.getElementById('fb_id').value = data.FeedbackID;
    document.getElementById('fb_student_id').value = data.StudentID;
    document.getElementById('fb_event_id').value = data.EventID;
    document.getElementById('fb_comment').value = data.Comment;
    document.getElementById('fb_rating').value = data.Rating;
    document.getElementById('fb_date').value = data.Date;

    // Clear manual inputs
    document.getElementById('fb_student_id_manual').value = '';
    document.getElementById('fb_event_id_manual').value = '';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}