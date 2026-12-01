<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'opapa@gmail.com') {
    header("Location: Login.html");
    exit();
}

$host   = "localhost";
$port   = "3306";
$dbname = "movies-ocean";
$user   = "root";
$pass   = "";

$conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $stmt = $conn->prepare("INSERT INTO movies (title, description, image, genre, year, page) VALUES (:title, :desc, :image, :genre, :year, :page)");
    $stmt->execute([
        ':title' => $_POST['title'],
        ':desc'  => $_POST['description'],
        ':image' => $_POST['image'],
        ':genre' => $_POST['genre'],
        ':year'  => $_POST['year'],
        ':page'  => $_POST['page']
    ]);
    header("Location: admin.php");
    exit();
}

if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $stmt = $conn->prepare("DELETE FROM movies WHERE id = :id");
    $stmt->execute([':id' => $_POST['id']]);
    header("Location: admin.php");
    exit();
}

if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $stmt = $conn->prepare("UPDATE movies SET title=:title, description=:desc, image=:image, genre=:genre, year=:year, page=:page WHERE id=:id");
    $stmt->execute([
        ':title' => $_POST['title'],
        ':desc'  => $_POST['description'],
        ':image' => $_POST['image'],
        ':genre' => $_POST['genre'],
        ':year'  => $_POST['year'],
        ':page'  => $_POST['page'],
        ':id'    => $_POST['id']
    ]);
    header("Location: admin.php");
    exit();
}

$movies = $conn->query("SELECT * FROM movies ORDER BY genre, id")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin | Movies Ocean</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            background: url(solo-leveling.jpg) ;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: white;
            padding: 30px;
            min-height: 100vh;
        }
        h1 {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 30px;
            letter-spacing: 2px;
        }
        h2 {
            margin-bottom: 15px;
            font-size: 1.2rem;
            color: #d8b4fe;
        }
        .logout {
            float: right;
            background: #d00000;
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }
        .logout:hover { background: #a00000; }

        .add-form {
            background: rgba(255,255,255,0.07);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 40px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin: 6px 0 14px 0;
            border-radius: 6px;
            border: none;
            background: rgba(255,255,255,0.15);
            color: white;
            font-size: 0.95rem;
        }
        input::placeholder, textarea::placeholder { color: rgba(255,255,255,0.5); }
        textarea { resize: vertical; }
        select option { background: #3c096c; color: white; }

        button { cursor: pointer; border: none; border-radius: 6px; font-weight: bold; padding: 9px 18px; }
        .btn-add    { background: #7209b7; color: white; }
        .btn-add:hover { background: #9d4edd; }
        .btn-delete { background: #d00000; color: white; }
        .btn-delete:hover { background: #a00000; }
        .btn-edit   { background: #4361ee; color: white; }
        .btn-edit:hover { background: #3a0ca3; }
        .btn-cancel { background: rgba(255,255,255,0.15); color: white; margin-left: 10px; }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            overflow: hidden;
        }
        th {
            background: rgba(255,255,255,0.12);
            padding: 12px 15px;
            text-align: left;
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        td {
            padding: 10px 15px;
            border-top: 1px solid rgba(255,255,255,0.07);
            font-size: 0.9rem;
            vertical-align: middle;
        }
        tr:hover td { background: rgba(255,255,255,0.05); }
        img.movie-thumb {
            width: 50px;
            height: 70px;
            object-fit: cover;
            border-radius: 5px;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-animation { background: #7209b7; }
        .badge-action    { background: #d00000; }
        .badge-new       { background: #4361ee; }

        .edit-form {
            display: none;
            background: rgba(255,255,255,0.07);
            padding: 25px;
            border-radius: 12px;
            margin-top: 40px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .form-row .full { grid-column: 1 / -1; }
    </style>
</head>
<body>

    <a href="logout.php" class="logout">Log out</a>
    <h1>🎬 Admin Panel 🎬</h1>

    <div class="add-form">
        <h2>Add New Movie</h2>
        <form method="POST">
            <input type="hidden" name="action" value="add" />
            <div class="form-row">
                <div>
                    <input type="text" name="title" placeholder="Title" required />
                </div>
                <div>
                    <input type="number" name="year" placeholder="Year" required />
                </div>
                <div>
                    <input type="text" name="image" placeholder="Poster" required />
                </div>
                <div>
                    <input type="text" name="page" placeholder="Page" required />
                </div>
                <div>
                    <select name="genre" required>
                        <option value="" disabled selected>Select genre</option>
                        <option value="animation">Animation</option>
                        <option value="action">Action</option>
                        <option value="new">New</option>
                    </select>
                </div>
                <div class="full">
                    <textarea name="description" placeholder="Description" rows="3"></textarea>
                </div>
            </div>
            <button type="submit" class="btn-add">+ Add Movie</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Poster</th>
            <th>Title</th>
            <th>Genre</th>
            <th>Year</th>
            <th>Page</th>
            <th>Actions</th>
        </tr>
        <?php if (empty($movies)): ?>
        <tr>
            <td colspan="7" style="text-align:center; padding:30px; color:rgba(255,255,255,0.4);">
                No movies yet — add one above.
            </td>
        </tr>
        <?php endif; ?>
        <?php foreach ($movies as $movie): ?>
        <tr>
            <td><?php echo $movie['id']; ?></td>
            <td>
                <img
                    class="movie-thumb"
                    src="<?php echo htmlspecialchars($movie['image']); ?>"
                    alt="<?php echo htmlspecialchars($movie['title']); ?>"
                />
            </td>
            <td><?php echo htmlspecialchars($movie['title']); ?></td>
            <td>
                <span class="badge badge-<?php echo htmlspecialchars($movie['genre']); ?>">
                    <?php echo htmlspecialchars($movie['genre']); ?>
                </span>
            </td>
            <td><?php echo htmlspecialchars($movie['year']); ?></td>
            <td><?php echo htmlspecialchars($movie['page']); ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="delete" />
                    <input type="hidden" name="id" value="<?php echo $movie['id']; ?>" />
                    <button
                        type="submit"
                        class="btn-delete"
                        onclick="return confirm('Delete <?php echo htmlspecialchars($movie['title']); ?>?')"
                    >Delete</button>
                </form>
                <button
                    class="btn-edit"
                    onclick="fillEdit(<?php echo htmlspecialchars(json_encode($movie)); ?>)"
                >Edit</button>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div id="editForm" class="edit-form">
        <h2>Edit Movie</h2>
        <form method="POST">
            <input type="hidden" name="action" value="edit" />
            <input type="hidden" name="id" id="edit_id" />
            <div class="form-row">
                <div>
                    <input type="text" name="title" id="edit_title" placeholder="Title" required />
                </div>
                <div>
                    <input type="number" name="year" id="edit_year" placeholder="Year" />
                </div>
                <div>
                    <input type="text" name="image" id="edit_image" placeholder="Poster" />
                </div>
                <div>
                    <input type="text" name="page" id="edit_page" placeholder="Page" />
                </div>
                <div>
                    <select name="genre" id="edit_genre">
                        <option value="animation">Animation</option>
                        <option value="action">Action</option>
                        <option value="new">New</option>
                    </select>
                </div>
                <div class="full">
                    <textarea name="description" id="edit_description" placeholder="Description" rows="3"></textarea>
                </div>
            </div>
            <button type="submit" class="btn-edit">Save Changes</button>
            <button type="button" class="btn-cancel" onclick="document.getElementById('editForm').style.display='none'">Cancel</button>
        </form>
    </div>

    <script>
        function fillEdit(movie) {
            document.getElementById('editForm').style.display        = 'block';
            document.getElementById('edit_id').value                 = movie.id;
            document.getElementById('edit_title').value              = movie.title;
            document.getElementById('edit_year').value               = movie.year;
            document.getElementById('edit_image').value              = movie.image;
            document.getElementById('edit_page').value               = movie.page;
            document.getElementById('edit_description').value        = movie.description;
            document.getElementById('edit_genre').value              = movie.genre;
            document.getElementById('editForm').scrollIntoView({ behavior: 'smooth' });
        }
    </script>

</body>
</html>