<style>
    .font-blue {
        font-family: Arial, Helvetica, sans-serif;
        color: blue;
    }

    .font-green-text-center {
        font-family: Arial, Helvetica, sans-serif;
        color: green;
        text-align: center;
    }

    .card {
        border: 1px solid blue;
        border-radius: 10px;
        padding: 8px;
        width: fit-content;
        height: fit-content;
        background-color: purple;
    }

    .circle {
        border: 1px solid blue;
        border-radius: 100%;
        padding: 8px;
        width: 80px;
        height: 80px;
        background-color: blue;
    }

    .flex {
        display: flex;
        gap: 10px;
    }
</style>

<h1 class="font-blue">halaman awal</h1>
<div class="flex">
    <div class="card">
        <h1 class="font-green-text-center">zikri</h1>
    </div>
    <div class="circle">
        <h1 class="font-green-text-center">zikri</h1>
    </div>
</div>

<a href="/blog">
    <button>
        halaman blog
    </button>
</a>

<a href="/about">
    <button>
        halaman about
    </button>
</a>
{{--
#tugas 1
- bikin route baru -
- bikin tombol di welcome mengarah kehalaman tersebut -
- dihalaman tersebut buatkan tombol mengarah ke blog

#tugas 2
- buat heading/text baru
- tambahkan class font-green-text-center
- jadi textnya itu warnanya ijo dan berada ditengah

#tugas 3
- buat card baru
- tambahkan class card-blue
- bordernya putus" warna merah bg warna biru
- lengkungan bordernya 30px
--}}
