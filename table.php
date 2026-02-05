<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"  integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"  integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
 </head>
 <style>
  body{
    background-image: url('https://i.pinimg.com/1200x/48/5b/73/485b7357ce0c7cf5e459f15fbd144070.jpg');
  }
 </style>
  <body >
     <div class="container mt-4 p-3 shadow  rounded-2 w-75 " style=" border-radius: 10px;">
       <!-- Button trigger modal -->
       <button id="add" type="button" class="btn btn-outline-dark float-end mb-3" data-bs-toggle="modal" data-bs-target="#exampleModal">
        + Add Student
       </button>
       <table class="table text-center table-hover mt-4" style="border: 2px solid black; border-radius: 10px;">
            <thead>
                <tr class="table-warning " >
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Profile</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            require 'conn.php';
            $select="SELECT * FROM tbl_student";
            $result=$conn->query($select);
            while($row=mysqli_fetch_assoc($result)){
              echo'      
              <tr class="align-middle">
                    <td>'.$row['id'].'</td>
                    <td>'.$row['name'].'</td>
                    <td>'.$row['gender'].'</td>
                    <td>
                      <img  width="60px" height="55px" class="rounded-circle object-fit-cover" 
                      src="'.$row['profile'].'" alt="">
                    </td>
                     <td>
                    <div class="d-flex justify-content-center gap-2">
                           <button  class="btn btn-outline-danger delete">Delete</button>
                           <button  class="btn btn-outline-warning edit" data-bs-toggle="modal" data-bs-target="#exampleModal">Edit</button>
                    </div>
                    </td>
                  </tr>
  
              ';
            }

            ?>  
                       
            <!-- Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                      <form id="form" action="" method="post" enctype="multipart/form-data">
                          <input type="hidden" name="id" id="id">
                          <div class="mb-3">
                              <label for="" class="form-label fw-bold">Username</label>
                              <input name="username" id="username" type="text" class="form-control" placeholder="Username...">
                          </div>

                          <div class="mb-3">
                              <label for="" class="form-label fw-bold">Gender</label>
                              <select name="gender" id="gender" class="form-select">
                                      <option value="">--other--</option>
                                      <option value="male">male</option>
                                      <option value="female">female</option>
                              </select>
                          </div>   

                          <div class="mb-3">
                              <label for="" class="fw-bold form-label" >Profile</label> <br>
                              <img  id="image" width="170px" height="170px" class="rounded-circle object-fit-cover" 
                               src="https://i.pinimg.com/736x/d3/b5/f4/d3b5f416a79eb7e08013687489714861.jpg" alt="">
                              <input  type="file" name="file" id="file" class="form-control" >
                          </div>

                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          <button type="button" id="save" class="btn btn-primary" data-bs-dismiss="modal" >Save</button>
                          <button type="button" id="update" class="btn btn-info" data-bs-dismiss="modal">Update</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>         
         </table>
     </div>
   </body>
</html>
<script>
    $(document).ready(function(){

    $('#add').click(function(){
      $('#update').hide();
      $('#save').show();
      $('#exampleModalLabel').text('Add Student');
      $('#form').trigger('reset');
      $('#image').attr(
        'src',
        'https://i.pinimg.com/736x/d3/b5/f4/d3b5f416a79eb7e08013687489714861.jpg'
      );
      currentRow = null;
    });

    $('#save').click(function(){
      const username=$('#username').val()
      const gender=$('#gender').val()
      const file=$("#file")[0].files[0]
      const imgurl=URL.createObjectURL(file)

      let formdata= new FormData()
      formdata.append('username',username)
      formdata.append('gender',gender)
      formdata.append('file',file)
      $.ajax({
        url:'insert.php',
        method:'POST',
        data:formdata,
        contentType:false,
        processData:false,
        success:function(response){
          $('#form').trigger('reset');
          $('tbody').append(`
           <tr class="align-middle">
                  <td>${response}</td>
                    <td>${username}</td>
                    <td>${gender}</td>
                    <td>
                      <img  width="60px" height="55px" class="rounded-circle object-fit-cover" 
                      src="${imgurl}" alt="">
                    </td>
                     <td>
                    
                      <button class="btn btn-outline-danger delete">Delete</button>
                      <button class="btn btn-outline-warning edit">Edit</button>

                    </td>
                  </tr> 
          `);
        }
      })
    })
    
    $(document).on('click', '.edit', function(){
          currentRow = $(this).closest('tr');
          $('#update').show();
          $('#save').hide();
          $('#exampleModalLabel').text('Update Student');

          $('#id').val(currentRow.find('td:eq(0)').text().trim());
          $('#username').val(currentRow.find('td:eq(1)').text().trim());
          $('#gender').val(currentRow.find('td:eq(2)').text().trim());
          const profile = currentRow.find('td:eq(3) img').attr('src');
          $('#image').attr('src', profile);
    
          $('#update').click(function(){
              if(!currentRow) return;

              const id = $('#id').val();
              const username = $('#username').val();
              const gender = $('#gender').val();
              const file = $('#file')[0].files[0];

              let formdata = new FormData();
              formdata.append('id', id);
              formdata.append('username', username);
              formdata.append('gender', gender);
              if(file) formdata.append('file', file);

              $.ajax({
                  url:'update.php',
                  method:'POST',
                  data:formdata,
                  contentType:false,
                  processData:false,
                  success:function(){
                      currentRow.find('td:eq(1)').text(username);
                      currentRow.find('td:eq(2)').text(gender);
                      if(file){
                          currentRow.find('td:eq(3) img').attr('src', URL.createObjectURL(file));
                      }
                      currentRow = null;
                  }
              });
          });
      });

      $(document).on('click','.delete',function(){
        if(!confirm("Are you sure?"))return
        const row=$(this).closest('tr');
        const id=row.find('td:first').text().trim()
        console.log(id);

        $.ajax({
          url:'delete.php',
          method:'POST',
          data:{
            id
          },
          success:function(res){
            row.remove()
          }

        })
    })  

      $('#file').hide()
        $('#image').click(function(){
            $('#file').click()
        })
        $('#file').change(function(){
            const file=this.files[0];
            if(file){
                const image=URL.createObjectURL(file)
                $('#image').attr('src',image)
            }
        })
     
  })
        

</script>
 


