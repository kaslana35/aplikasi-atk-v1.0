"""Buat Laporan_Akhir.docx dari Laporan_Akhir.html (sumber tunggal)."""
from html import unescape
from html.parser import HTMLParser

from docx import Document
from docx.shared import Cm, Pt

HTML = "Laporan_Akhir.html"
DOCX = "Laporan_Akhir.docx"


class ReportParser(HTMLParser):
    def __init__(self):
        super().__init__()
        self.items = []
        self.stack = []
        self.buf = None
        self.table = None
        self.row = None
        self.cell = None

    def handle_starttag(self, tag, attrs):
        if tag in ("style", "script", "head"):
            self.stack.append(tag)
        elif tag in ("h1", "h2", "h3", "p"):
            self.buf = []
            self.stack.append(tag)
        elif tag == "table":
            self.table = []
            self.stack.append("table")
        elif tag == "tr" and self.table is not None:
            self.row = []
        elif tag in ("th", "td") and self.row is not None:
            self.cell = []
        elif tag == "br":
            if self.cell is not None:
                self.cell.append("\n")
            elif self.buf is not None:
                self.buf.append("\n")

    def handle_data(self, data):
        if self.cell is not None:
            self.cell.append(data)
        elif self.buf is not None:
            self.buf.append(data)

    def handle_endtag(self, tag):
        if tag in ("h1", "h2", "h3", "p"):
            teks = unescape("".join(self.buf or [])).strip()
            if teks:
                self.items.append((tag, teks))
            self.buf = None
            if self.stack and self.stack[-1] == tag:
                self.stack.pop()
        elif tag in ("th", "td"):
            if self.cell is not None and self.row is not None:
                self.row.append(unescape("".join(self.cell)).strip())
                self.cell = None
        elif tag == "tr":
            if self.row is not None and self.table is not None:
                self.table.append(self.row)
                self.row = None
        elif tag == "table":
            if self.table is not None:
                self.items.append(("table", self.table))
                self.table = None
            if self.stack and self.stack[-1] == "table":
                self.stack.pop()
        elif tag in ("style", "script", "head"):
            if self.stack and self.stack[-1] == tag:
                self.stack.pop()


def bersihkan(teks):
    return " ".join(teks.split())


def main():
    with open(HTML, encoding="utf-8") as f:
        source = f.read()

    parser = ReportParser()
    parser.feed(source)

    doc = Document()
    section = doc.sections[0]
    section.top_margin = Cm(2)
    section.bottom_margin = Cm(2)
    section.left_margin = Cm(2)
    section.right_margin = Cm(2)

    normal = doc.styles["Normal"]
    normal.font.name = "Calibri"
    normal.font.size = Pt(10)

    for kind, value in parser.items:
        if kind == "h1":
            doc.add_heading(bersihkan(value), 0)
        elif kind == "h2":
            doc.add_heading(bersihkan(value), 1)
        elif kind == "h3":
            doc.add_heading(bersihkan(value), 2)
        elif kind == "p":
            doc.add_paragraph(bersihkan(value))
        elif kind == "table":
            if not value:
                continue
            cols = max(len(row) for row in value)
            table = doc.add_table(rows=1, cols=cols)
            table.style = "Table Grid"
            for i, text in enumerate(value[0]):
                table.rows[0].cells[i].text = bersihkan(text)
            for row in value[1:]:
                cells = table.add_row().cells
                for i, text in enumerate(row):
                    if i < cols:
                        cells[i].text = bersihkan(text)
            for row in table.rows:
                for cell in row.cells:
                    for p in cell.paragraphs:
                        for run in p.runs:
                            run.font.size = Pt(8)
            doc.add_paragraph()

    doc.save(DOCX)
    print(f"docx={DOCX} elemen={len(parser.items)}")


if __name__ == "__main__":
    main()
