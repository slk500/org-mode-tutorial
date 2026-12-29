# Org mode tutorial

An interactive tutorial for the basics of [Org mode](https://orgmode.org/),
in the browser. No Emacs needed. [Check it out online.](https://slawomir-grochowski.com/apps/org-mode-tutorial/)

You edit a small document with the real Org shortcuts, and each step is
checked as you do it. There are eight short lessons:

1. Headings
2. Folding
3. Reorder
4. Subheadings
5. TODO / DONE
6. Priority
7. Lists
8. Checklist

## Usage

Download `org-mode-tutorial.html` and open it in a browser. It is a single
file without dependencies.

## Usage stats (optional)

When the page is served over HTTP, it sends visits and opened and solved
lessons to `track.php`, with a random id kept in the browser. Nothing is sent
when you open the file locally.

To collect the stats, put `track.php` and `stats.php` next to the page on a
server with PHP 8 and make `data/` writable. `stats.php` shows the summary. It
is public and linked from the tutorial. The log holds only the time, the random
id and the lesson, no names or IP addresses.

## Contributing

Feel free to modify the tutorial and make it your own. Ideas for new lessons
and improvements are very welcome:
[open an issue](https://github.com/slk500/org-mode-tutorial/issues) or send a
pull request.

## License

Copyright (C) 2026 Slawomir Grochowski

GNU General Public License, version 3 or later. See [LICENSE](LICENSE).
