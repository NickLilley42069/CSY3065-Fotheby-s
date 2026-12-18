Everytime I need to open my system, run;
    docker run --rm -it --name fothebys -p 8000:80 -v "${PWD}:/var/www/html" fothebys

Customer side
    http://localhost:8000/templates/customer/index.html.php
    
Admin side
    http://localhost:8000/templates/admin/adminIndex.html.php