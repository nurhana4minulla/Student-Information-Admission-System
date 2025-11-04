document.addEventListener('DOMContentLoaded', () => {

    // handle "Other" checkbox for ethnicity
    const ethnicityOther = document.getElementById('ethnicityOther');
    const ethnicityOtherText = document.getElementById('ethnicityOtherText');
    if (ethnicityOther) {
        ethnicityOther.addEventListener('change', () => {
            ethnicityOtherText.style.display = ethnicityOther.checked ? 'block' : 'none';
            ethnicityOtherText.required = ethnicityOther.checked;
            if (!ethnicityOther.checked) ethnicityOtherText.value = ''; 
        });
    }

    // handle "Other" checkbox for disability
    const disabilityOther = document.getElementById('disabilityOther');
    const disabilityOtherText = document.getElementById('disabilityOtherText');
    if (disabilityOther) {
        disabilityOther.addEventListener('change', () => {
            disabilityOtherText.style.display = disabilityOther.checked ? 'block' : 'none';
            disabilityOtherText.required = disabilityOther.checked;
            if (!disabilityOther.checked) disabilityOtherText.value = ''; 
        });
    }

    // signature preview 
    function setupSignaturePreview(inputFileId, previewContainerId) {
        const inputFile = document.getElementById(inputFileId);
        const previewContainer = document.getElementById(previewContainerId);

        if (inputFile && previewContainer) {
            inputFile.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewContainer.innerHTML = `<img src="${e.target.result}" alt="Signature Preview">`;
                    };
                    reader.readAsDataURL(this.files[0]);
                } else {
                    previewContainer.innerHTML = ''; 
                }
            });
        }
    }

    setupSignaturePreview('studentSignature', 'studentSignaturePreview');
    setupSignaturePreview('parentSignature', 'parentSignaturePreview');

    // terms modal
    const termsModal = document.getElementById('termsModal');
    const termsLink = document.getElementById('termsLink');
    const closeButtons = document.querySelectorAll('.close-button, .modal-close-btn');
    const agreeTermsCheckbox = document.getElementById('agreeTerms');

    if (termsLink) {
        termsLink.addEventListener('click', (e) => {
            e.preventDefault();
            termsModal.classList.add('show');
        });
    }

    closeButtons.forEach(button => {
        button.addEventListener('click', () => {
            termsModal.classList.remove('show');
        });
    });

    window.addEventListener('click', (e) => {
        if (e.target === termsModal) {
            termsModal.classList.remove('show');
        }
    });


    // dynamic academic programs
    const collegeSelection = document.getElementById('collegeSelection');
    const academicProgram = document.getElementById('academicProgram');

    const academicProgramsData = {
        'College of Agriculture': [
            'BAT (Agricultural Technology)',
            'BS Agribusiness (BSAB)',
            'BS Agriculture (BSA)',
            'BS Food Technology (BSFT)'
        ],
        'College of Liberal Arts': [
            'BA English Language Studies',
            'BA Filipino',
            'BA History',
            'BA Mass Communication - Broadcasting',
            'BA Mass Communication - Journalism',
            'BA Political Science',
            'BS Accountancy',
            'BS Economics',
            'BS Psychology'
        ],
        'College of Architecture': [
            'BS Architecture'
        ],
        'College of Nursing': [
            'BS Nursing'
        ],
        'College of Asian and Islamic Studies': [
            'BS Asian Studies',
            'BS Islamic Studies'
        ],
        'College of Computing Studies': [
            'ACT - Application Development',
            'ACT - Networking',
            'BS Computer Science (BSCS)',
            'BS Information Technology (BSIT)'
        ],
        'College of Forestry and Environmental Studies': [
            'BS Agroforestry',
            'BS Environmental Science',
            'BS Forestry'
        ],
        'College of Criminal Justice Education': [
            'BS Criminology'
        ],
        'College of Home Economics': [
            'BS Home Economics',
            'BS Hospitality Management',
            'BS Nutrition and Dietetics'
        ],
        'College of Engineering': [
            'BS Agricultural Biosystems Engineering',
            'BS Civil Engineering',
            'BS Computer Engineering',
            'BS Electrical Engineering',
            'BS Electronics Engineering',
            'BS Environmental Engineering',
            'BS Geodetic Engineering',
            'BS Industrial Engineering',
            'BS Mechanical Engineering',
            'BS Sanitary Engineering'
        ],
        'College of Public Administration and Development Studies': [
            'B Public Administration'
        ],
        'College of Sports Science and Physical Education': [
            'BPED (Bachelor of Physical Education)',
            'BSESS (Bachelor of Science in Exercise and Sports Sciences)'
        ],
        'College of Science and Mathematics': [
            'BS Biology',
            'BS Chemistry',
            'BS Mathematics',
            'BS Physics',
            'BS Statistics'
        ],
        'College of Social Work and Community Development': [
            'BS Community Development',
            'BS Social Work'
        ],
        'College of Teacher Education': [
            'B Culture and Arts Education',
            'B Early Childhood Education',
            'B Elementary Education',
            'B Secondary Education',
            'B Secondary Education - English',
            'B Secondary Education - Filipino',
            'B Secondary Education - Mathematics',
            'B Secondary Education - Sciences',
            'B Secondary Education - Social Studies',
            'B Secondary Education - Values Education',
            'B Special Needs Education'
        ]
    };

    function updateAcademicPrograms() {
        const selectedCollege = collegeSelection.value;
        const currentProgramValue = academicProgram.value; 
        
        academicProgram.innerHTML = '<option value="">Select Academic Program...</option>'; 
        academicProgram.disabled = true; 

        if (selectedCollege && academicProgramsData[selectedCollege]) {
            academicProgramsData[selectedCollege].forEach(program => {
                const option = document.createElement('option');
                option.value = program;
                option.textContent = program;
                
                if (program === currentProgramValue) {
                    option.selected = true;
                }

                academicProgram.appendChild(option);
            });
            academicProgram.disabled = false; 
            academicProgram.value = currentProgramValue; 
        }
        
        // if the previously selected college doesn't match, reset the program
        if (!academicProgramsData[selectedCollege] || !academicProgramsData[selectedCollege].includes(currentProgramValue)) {
             academicProgram.value = "";
        }
    }

    // event listener for college selection change
    if (collegeSelection) {
        collegeSelection.addEventListener('change', updateAcademicPrograms);
    }
    
    updateAcademicPrograms(); 


    const sameAsCurrentCheckbox = document.getElementById('sameAsCurrent');
    if (sameAsCurrentCheckbox) {
        const currentFields = ['currentHouseStreet', 'currentBarangay', 'currentCity', 'currentProvince', 'currentZipCode', 'mobileNumber', 'telephoneNumber']; 
        const permanentFields = ['permanentHouseStreet', 'permanentBarangay', 'permanentCity', 'permanentProvince', 'permanentZipCode', 'permanentMobileNumber', 'permanentTelephoneNumber'];

        sameAsCurrentCheckbox.addEventListener('change', function() {
            if (this.checked) {
                for (let i = 0; i < currentFields.length; i++) {
                    const currentInput = document.getElementById(currentFields[i]);
                    const permanentInput = document.getElementById(permanentFields[i]);
                    if (currentInput && permanentInput) {
                        permanentInput.value = currentInput.value;
                    }
                }
            } else {
                for (let i = 0; i < permanentFields.length; i++) {
                     const permanentInput = document.getElementById(permanentFields[i]);
                     if (permanentInput) {
                        // permanentInput.value = ''; // uncomment to clear fields
                        // permanentInput.readOnly = false; // uncomment if making read-only above
                     }
                }
            }
        });
    }

    // unsaved changes warnjng
    const studentForm = document.getElementById('admissionForm'); 
    let studentFormIsDirty = false; 
    let studentFormIsSubmitting = false; 

    function setStudentFormDirty() {
        studentFormIsDirty = true;
        studentForm.removeEventListener('input', setStudentFormDirty);
        studentForm.removeEventListener('change', setStudentFormDirty);
    }

    studentForm.addEventListener('input', setStudentFormDirty);
    studentForm.addEventListener('change', setStudentFormDirty);

    studentForm.addEventListener('submit', function() {
        studentFormIsSubmitting = true;
    });

    window.addEventListener('beforeunload', function (e) {
        if (studentFormIsDirty && !studentFormIsSubmitting) {
            const confirmationMessage = 'You have unsaved changes. Are you sure you want to leave? Your entered data will be lost.';
            e.returnValue = confirmationMessage; 
            return confirmationMessage; 
        }
    });
  

//end
});