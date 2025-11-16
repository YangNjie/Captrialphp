
function swapCourse(course){

   let courseId = document.getElementById(course.id);
   let parent = courseId.parentNode;
   let availableCourseTable = document.getElementById('AvailableCourseTable');
   let selectedCourcesTable = document.getElementById( 'SelectedCourseTable');
   

   if(availableCourseTable.contains(parent)){
      selectedCourcesTable.appendChild(courseId);
   }else{
    availableCourseTable.appendChild(courseId);
      
   }
}

