<?php

	require base_path( 'views/partials/head.php' ) ?>

<?php
	require base_path( 'views/partials/nav.php' ); ?>

<?php
	require base_path( 'views/partials/banner.php' ) ?>
    <main>
        <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
            <p class="mb-6"><a href="/notes" class="text-blue-600 hover:underline "><-Go back</a></p>

            <p class="text-black-500 ">
				<?= htmlspecialchars( $note['body'] ) ?>
            </p>

            <footer class="mt-7">
                <a href="/note/edit?id=<?= $note['id'] ?>"
                   class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    Edit
                </a>
            </footer>

            <form method="post" class="mt-4">
                <input type="hidden" name="_method" value="DELETE">
                <input type="hidden" name="id" value="<?= $note['id'] ?>">
                <button class="text-md text-red-500 rounded-lg bg-gray-200 px-3 py-2">Delete</button>
            </form>
        </div>

    </main>
<?php
	require base_path( 'views/partials/footer.php' ) ?>