<style>
    footer {
        position: relative;
        bottom: 0;
        width: 100%;
        height: 100px;
    }

    a {
        text-decoration: none !important;
        color: inherit !important;
    }

    .underline-hover {
        position: relative;
    }

    .underline-hover::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -2px;
        width: 0;
        height: 2px;
        background-color: #000;
        transition: width 0.5s;
    }

    .underline-hover:hover::after {
        width: 100%;
    }
</style>
    <footer class="text-center text-lg-start bg-body-tertiary text-muted">
        <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
            © 2024 Copyright :
            <a class="text-reset fw-bold" href="../view/blogs.php">@TrueTone</a>
        </div>
    </footer>
</div>
</body>

</html>