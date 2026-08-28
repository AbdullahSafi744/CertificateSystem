       
        var templatesBox = []; 
        var studentsBox = []; 
        var chosenTemplate = null; 

        
        fetch('http://127.0.0.1:8000/api/templates')
                .then(function(response) { return response.json();           
        })
           .then(function(data) {
                templatesBox = data.data; 
                drawTemplates(templatesBox); 
            });

        function drawTemplates(arrayToDraw) {
            var listDiv = document.getElementById('templateList');
            listDiv.innerHTML = '';
            
            for (var i = 0; i < arrayToDraw.length; i++){
                var template = arrayToDraw[i];
           
                var item = document.createElement('div');
                item.className = 'list-item';
                item.textContent = template.template_name;
                
                item.onclick = function() {
                    chosenTemplate = template;
                    showPreview(); 
                    
                    var allItems = document.getElementsByClassName('list-item');
                    for(var j=0; j<allItems.length; j++)
                    {
                         allItems[j].classList.remove('active'); 
                    }
                    this.classList.add('active');
                };
                
                listDiv.appendChild(item);
            }
        }

     
        function searchTemplates() {
            var text = document.getElementById('templateSearch').value.toLowerCase();
            var filtered = [];
            
            for (var i = 0; i < templatesBox.length; i++) {
                if (templatesBox[i].template_name.toLowerCase().includes(text)) {
                    filtered.push(templatesBox[i]);
                }
            }
            drawTemplates(filtered); 
        }

        
        fetch('http://127.0.0.1:8000/api/students')
            .then(function(response) { return response.json(); })
            .then(function(data) {
                studentsBox = data.data; 
                drawStudents(studentsBox);
            });

    
        function drawStudents(arrayToDraw) {
            var listDiv = document.getElementById('studentList');
            listDiv.innerHTML = ''; 
            
            for (var i = 0; i < arrayToDraw.length; i++) {
                var student = arrayToDraw[i];
                
                var wrapper = document.createElement('div');
                wrapper.className = 'form-check text-warning mb-2';
                
                var checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.className = 'form-check-input';
                checkbox.value = student.id;
                
                var label = document.createElement('label');
                label.className = 'form-check-label fw-semibold text-dark';
                label.textContent = student.name + ' (' + student.course_name + ')';
                
                wrapper.appendChild(checkbox);
                wrapper.appendChild(label);
                listDiv.appendChild(wrapper);
            }
        }

    
        function searchStudents() {
            var text = document.getElementById('studentSearch').value.toLowerCase();
            var filtered = [];
            
            for (var i = 0; i < studentsBox.length; i++) {
                if (studentsBox[i].name.toLowerCase().includes(text)) {
                    filtered.push(studentsBox[i]);
                }
            }
            drawStudents(filtered);
        }

 
        var isAllSelected = false;
        function toggleAll(button) {
            isAllSelected = !isAllSelected; 
            var checkboxes = document.querySelectorAll('#studentList input[type="checkbox"]');
            
            for (var i = 0; i < checkboxes.length; i++) {
                checkboxes[i].checked = isAllSelected;
            }
            
          
            if (isAllSelected) {
                button.textContent = 'Unselect All';
            } else {
                button.textContent = 'Select All';
            }
        }

        
        function showPreview() {
            var previewDiv = document.getElementById('Preview');
            
        
            var logoUrl = 'http://127.0.0.1:8000/storage/' + chosenTemplate.logo_path;
            
         
            var dateObj = new Date(chosenTemplate.certificate_date);
            var formattedDate = dateObj.toLocaleDateString();
            
            var html = '';
            html += '<img src="' + logoUrl + '" class="cert-logo" alt="Logo">';
            html += '<div class="cert-title">' + chosenTemplate.certificate_title + '</div>';
            html += '<div class="cert-org">Proudly presented by ' + chosenTemplate.organization_name + '</div>';
            html += '<p style="margin-top: 20px; font-size: 18px;">This is proudly presented to</p>';
            html += '<div class="cert-name fw-bold">[ Student Name ]</div>';
            html += '<div class="cert-desc ">' + chosenTemplate.description + '</div>';
            html += '<div class="cert-date">Date: ' + formattedDate + '</div>';

            previewDiv.innerHTML = html;
        }


function generateCertificates() {
    
    
    if (chosenTemplate === null) {
        alert("Please select a template first.");
        return;
    }

    var checkboxes = document.querySelectorAll('#studentList input[type="checkbox"]:checked');
    
    if (checkboxes.length === 0) {
        alert("Please select at least one student.");
        return;
    }

    var studentIds = [];
    for (var i = 0; i < checkboxes.length; i++) {
        studentIds.push(checkboxes[i].value);
    }

    var dataPackage = {
        template_id: chosenTemplate.id,
        student_ids: studentIds
    };
    var btn = document.querySelector('.generate-btn');
    btn.innerText = 'Generating...';
    btn.disabled = true;



    fetch('http://127.0.0.1:8000/api/generate-certificate', {
        method: 'POST',
        // headers tell the laravel that send the data in the json and again give the resoponse in the json
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(dataPackage)
    })
    .then(function(response) {
        if (!response.ok) {
            return response.json().then(function(data) {
                
                var errorMsg = data.message || "Laravel could not make the PDF.";
                toastr.error(errorMsg, 'Error!');
                throw new Error("Server Error");
            });
        }
        return response.blob();
    })
    .then(function(file) {
        
        var link = document.createElement('a');
        link.href = window.URL.createObjectURL(file);
        link.download = 'certificates.pdf';
        
        link.click();
        
        btn.innerText = 'Generate';
        btn.disabled = false;
    })
    .catch(function(error) {
        alert(error.message);
        
        btn.innerText = 'Generate';
        btn.disabled = false;
    });
}








//that is for the Student 
 function saveStudent() {
    var nameInfo = document.getElementById('studentName').value;
    var genderInfo = document.getElementById('studentGender').value;
    var courseInfo = document.getElementById('studentCourse').value;
    var emailnfo = document.getElementById('studentEmail').value;

    var studentData = {
        name: nameInfo,
        gender: genderInfo,
        course_name: courseInfo,
        email:emailnfo
    };

    fetch('http://127.0.0.1:8000/api/students', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(studentData)
    })
    .then(function(response) {
        if (!response.ok) {
            return response.json().then(function(err) { throw err; });
        }
        return response.json(); 
    })
    .then(function(data) {
        

           // if the insertion of the form success that one hide the popou that is my information in the code 
        var modal = bootstrap.Modal.getInstance(document.getElementById('studentModal'));
        modal.hide();

        document.getElementById('studentForm').reset();

        studentsBox.push(data.data); 
        drawStudents(studentsBox);  

        alert(" You successfully! Added the Student  Thank You! ");
    })
    .catch(function(error) {
        var errorDiv = document.getElementById('studentError');
        errorDiv.classList.remove('d-none');
        
        if (error.errors && error.errors.name) {
            errorDiv.textContent = error.errors.name[0]; 
        } else {
            errorDiv.textContent = "Something went wrong. Please try again.";
        }
    });
}
        


function saveTemplate() {
    var formData = new FormData();

    formData.append('name', document.getElementById('templateName').value);
    formData.append('certificate_title', document.getElementById('templateTitle').value);
    formData.append('organization_name', document.getElementById('templateOrg').value);
    formData.append('certificate_date', document.getElementById('templateDate').value);
    formData.append('gender', document.getElementById('templateGender').value);
    formData.append('description', document.getElementById('templateDesc').value);

    var logoInput = document.getElementById('templateLogo');
    if (logoInput.files.length > 0) {
        formData.append('logo_path', logoInput.files[0]); 
    }

    fetch('http://127.0.0.1:8000/api/templates', {
        method: 'POST',
        headers: {
            'Accept': 'application/json' 
        },
        body: formData 
    })
    .then(function(response) {
        if (!response.ok) {
            return response.json().then(function(err) { throw err; });
        }
        return response.json();
    })
    .then(function(data) {
        
        var modal = bootstrap.Modal.getInstance(document.getElementById('templateModal'));
        modal.hide();

        document.getElementById('templateForm').reset();

        templatesBox.push(data.data); 
        drawTemplates(templatesBox);  

        toastr.success('Template created successfully!', 'Success');
    })
    .catch(function(error) {
        var errorDiv = document.getElementById('templateError');
        errorDiv.classList.remove('d-none');
        
        var firstError = "Something went wrong. Please check all fields.";
        for (var key in error.errors) {
            if (error.errors.hasOwnProperty(key)) {
                firstError = error.errors[key][0];
                break;
            }
        }
        errorDiv.textContent = firstError;
        toastr.error(firstError, 'Error');
    });
}