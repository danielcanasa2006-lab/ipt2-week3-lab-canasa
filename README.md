# IPT 2 Week 3 Lab - Mini User Directory

Name: Daniel P. Canasa 
Section: BSIT-3A

## Project files
- `users.php` - Displays the users, email, city, and company. Each user's name links to their posts.
- `posts.php` - Displays the posts for the selected user.
- `newpost.php` - Sends a new post to the practice API using POST.
- `style.css` - Simple page styling.
- `screenshot` - screenshots of the things done.

## How to run
1. Install and open XAMPP.
2. Put this project folder inside `C:\xampp\htdocs`.
3. Start **Apache**. MySQL is not needed.
4. Make sure your computer has internet access.
5. Open `http://localhost/ipt2-week3-lab/users.php` in your browser.
6. Make sure the PHP cURL extension is enabled in XAMPP.

## Part 3 test results

| Test | How I tested it | Expected result |
|---|---|---|
| Wrong URL | Temporarily change `/users` to `/userz` in `users.php`. | Friendly message with status 404. |
| No internet | Turn off Wi-Fi and reload `users.php`. | Friendly message with status 0. |
| User with no posts | Open `posts.php?userId=999`. | This user has no posts. |
| No userId | Open `posts.php` without a userId. | No user selected, with a link back. |

**Actual results:** Run each test on your computer and write what appeared here. Do not claim a test passed until you have tried it.

## Screenshots to add
Add your own screenshots below after running the project:
1. `users.php COLUMN WITH LINK`.
![users with link](<screenshot/Company column and user links.png>)

2. `newpost.php STATUS 201`
![status 201](<screenshot/status 201.png>)


3. `WRONG URL`.
![wrong url](screenshot/404.png)


4. `NO INTERNET`.
![no internet](<screenshot/no internet.png>)


5. `USER WITH NO POST`.
![user with no post](<screenshot/user with no post.png>)


6. `NO USERID`
![no userid](<screenshot/no userid.png>)


