<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.min.js" integrity="sha512-XKa9Hemdy1Ui3KSGgJdgMyYlUg1gM+QhL6cnlyTe2qzMCYm4nAZ1PsVerQzTTXzonUR+dmswHqgJPuwCq1MaAg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body>
    <section>
        <h1>Add Product</h1>
        <form action="" method="post" enctype="multipart/form-data">
        <div class="form_group">
            <label for="">Name</label>
            <input type="text" name="name" placeholder="Input your product name" required>
        </div>
        <div class="form_group">
            <label for="">Price</label>
            <input type="text" name="price" placeholder="Input your product price" required>
        </div>
        <div class="form_group">
            <label for="">Description</label>
           <textarea name="description" id=""></textarea>
        </div>
        <div class="form_group">
            <label for="">Image</label>
           <input type="file" name="image" required>
        </div>
        <div class="form_group">
            <label for="">Category</label>
            <select name="category" id=""></select>
        </div>
        <div class="">
             <input type="checkbox" name="attribute">
            <label for="">Has Attribute</label>
           
            <div class="" style="display: none;">
                <label for="">size</label>
                <input type="checkbox" value="M" name="size[]">M
                <input type="checkbox" value="L" name="size[]">L
                <input type="checkbox" value="XL" name="size[]">XL
                <input type="checkbox" value="XXL" name="size[]">XXL
            </div>
            <div class=""><input type=""></div>
        </div>
        </form>
    </section>
</body>
</html>