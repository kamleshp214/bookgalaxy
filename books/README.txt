This folder holds e-book PDF files.

For the demo, all books reference "books/sample.pdf".
Replace with real PDF files and update the pdf_file_path column in the database.

To add a real PDF:
1. Upload it to this folder (e.g. books/godan.pdf)
2. Run an SQL UPDATE:
   UPDATE books SET pdf_file_path = 'books/godan.pdf' WHERE title = 'Godan';

Public domain book PDFs:
  - https://www.gutenberg.org  (thousands of free books)
  - https://archive.org        (scanned books, PDFs available)
