/*

Not implemented yet:
Updates...
case 'add_student_to_course':
case 'add_instructor_to_course':

Aggregate reads
case 'get_courses_for_student':
case 'get_instructors_for_course':

//individual returns:
case 'get_student':
case 'get_instructor':    
case 'get_course':

*/


// Helper for POST requests
async function postData(endpoint, data) {
    const res = await fetch(`backend.php?endpoint=${endpoint}`, {
    method: 'POST',
    body: new URLSearchParams(data),
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    });
    return res.json();
}
// Helper for GET requests
async function getData(endpoint, params = {}) {
    const url = `backend.php?endpoint=${endpoint}` + (Object.keys(params).length ? `&${new URLSearchParams(params)}` : '');
    const res = await fetch(url);
    return res.json();
}


// CREATE
document.getElementById('addStudentForm').onsubmit = async e => {
    e.preventDefault();
    const form = e.target;
    await postData('add_student', { name: form.name.value, email: form.email.value });
    form.reset();
    fetchStudents();
};
document.getElementById('addInstructorForm').onsubmit = async e => {
    e.preventDefault();
    const form = e.target;
    await postData('add_instructor', { name: form.name.value, email: form.email.value });
    form.reset();
    fetchInstructors();
};
document.getElementById('addCourseForm').onsubmit = async e => {
    e.preventDefault();
    const form = e.target;
    await postData('add_course', {
    title: form.title.value,
    description: form.description.value,
    start_date: form.start_date.value,
    end_date: form.end_date.value
    });
    form.reset();
    loadCourses();
};


// READ
async function fetchStudents() {
    const students = await getData('students');
    let html = '<table><thead><tr><th>ID</th><th>Name</th><th>Email</th></tr></thead><tbody>';
    for (const s of students) html += `<tr><td>${s.StudentID}</td><td>${s.Name}</td><td>${s.Email}</td></tr>`;
    html += '</tbody></table>';
    document.getElementById('studentsTable').innerHTML = html;
}


async function loadCourses() {
    let courses = await getData('courses'); // Fetch courses once and store in cache
    updateCoursesTable(courses);
    updateCoursesDropdown(courses);
}

function updateCoursesTable(courses) {
    let html = '<table><thead><tr><th>ID</th><th>Title</th><th>Description</th><th>Start</th><th>End</th></tr></thead><tbody>';
    for (const c of courses) {
        html += `<tr><td>${c.CourseID}</td><td>${c.Title}</td><td>${c.Description}</td><td>${c.StartDate}</td><td>${c.EndDate}</td></tr>`;
    }
    html += '</tbody></table>';
    document.getElementById('coursesTable').innerHTML = html;
}

function updateCoursesDropdown(courses) {
    const dropdown = document.getElementById('courseSelect');
    dropdown.innerHTML = '<option value="">Select a course</option>';
    for (const course of courses) {
        dropdown.innerHTML += `<option value="${course.CourseID}">${course.Title}</option>`;
    }
}

document.getElementById('courseSelect').onchange = async function () {
    const courseId = this.value;
    if (courseId) {
        const students = await getData('students_in_course', { course_id: courseId });
        let html = '<table><thead><tr><th>ID</th><th>Name</th><th>Email</th></tr></thead><tbody>';
        for (const student of students) {
            html += `<tr><td>${student.StudentID}</td><td>${student.Name}</td><td>${student.Email}</td></tr>`;
        }
        html += '</tbody></table>';
        document.getElementById('studentsInCourseTable').innerHTML = html;
    } else {
        document.getElementById('studentsInCourseTable').innerHTML = '';
    }
}


async function fetchInstructors() {
    let instructors = await getData('instructors');
    updateInstructorsTable(instructors);
    updateInstructorsDropdown(instructors);
}

function updateInstructorsTable(instructors) {
    let html = '<table><thead><tr><th>ID</th><th>Name</th><th>Email</th></tr></thead><tbody>';
    for (const i of instructors) html += `<tr><td>${i.InstructorID}</td><td>${i.Name}</td><td>${i.Email}</td></tr>`;
    html += '</tbody></table>';
    document.getElementById('instructorsTable').innerHTML = html;
}

function updateInstructorsDropdown(instructors) {
    const dropdown = document.getElementById('instructorSelect');
    dropdown.innerHTML = '<option value="">Select an instructor</option>';
    for (const i of instructors) {
        dropdown.innerHTML += `<option value="${i.InstructorID}">${i.Name}</option>`;
    }
}

document.getElementById('instructorSelect').onchange = async function () {
    const instructorId = this.value;
    if (instructorId) {
        const courses = await getData('courses_for_instructor', { instructor_id: instructorId });
        let html = '<table><thead><tr><th>ID</th><th>Course Name</th></tr></thead><tbody>';
        for (const c of courses) {
            html += `<tr><td>${c.CourseID}</td><td>${c.Title}</td></tr>`;
        }
        html += '</tbody></table>';
        document.getElementById('coursesInInstructorTable').innerHTML = html;
    } else {
        document.getElementById('coursesInInstructorTable').innerHTML = '';
    }
}



// UPDATE
document.getElementById('updateStudentForm').onsubmit = async e => {
    e.preventDefault();
    const form = e.target;
    await postData('update_student', {
    student_id: form.student_id.value,
    name: form.name.value,
    email: form.email.value
    });
    form.reset();
    fetchStudents();
};
document.getElementById('updateInstructorForm').onsubmit = async e => {
    e.preventDefault();
    const form = e.target;
    await postData('update_instructor', {
    instructor_id: form.instructor_id.value,
    name: form.name.value,
    email: form.email.value
    });
    form.reset();
    fetchInstructors();
};
document.getElementById('updateCourseForm').onsubmit = async e => {
    e.preventDefault();
    const form = e.target;
    await postData('update_course', {
    course_id: form.course_id.value,
    title: form.title.value,
    description: form.description.value,
    start_date: form.start_date.value,
    end_date: form.end_date.value
    });
    form.reset();
    loadCourses();
};


// DELETE
document.getElementById('deleteStudentForm').onsubmit = async e => {
    e.preventDefault();
    const form = e.target;
    await postData('delete_student', { student_id: form.student_id.value });
    form.reset();
    fetchStudents();
};
document.getElementById('deleteInstructorForm').onsubmit = async e => {
    e.preventDefault();
    const form = e.target;
    await postData('delete_instructor', { instructor_id: form.instructor_id.value });
    form.reset();
    fetchInstructors();
};
document.getElementById('deleteCourseForm').onsubmit = async e => {
    e.preventDefault();
    const form = e.target;
    await postData('delete_course', { course_id: form.course_id.value });
    form.reset();
    loadCourses();
};



// Code to be executed when the DOM is ready after initial load
document.addEventListener("DOMContentLoaded", function() {
    fetchStudents();
    fetchInstructors();
    loadCourses();
});

