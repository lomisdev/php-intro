<?php

	require base_path( 'views/partials/head.php' ) ?>

<?php
	require base_path( 'views/partials/nav.php' ); ?>

<?php
	require base_path( 'views/partials/banner.php' ) ?>
    <main>
        <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
            <div class="space-y-10 divide-y divide-gray-900/10">
                <div class="grid grid-cols-1 gap-x-8 gap-y-8 md:grid-cols-3">
                    <form method="POST" action="/note"
                          class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl md:col-span-2">

                        <input type="hidden" name="_method" value="PATCH">
                        <input type="hidden" name="id" value="<?= $note['id'] ?>">
                        <div class="px-4 py-6 sm:p-8">
                            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                                <div class="col-span-full">
                                    <label for="body"
                                           class="block text-sm font-medium leading-6 text-gray-900">Body</label>
                                    <div class="mt-2">
                                        <textarea id="body" name="body" rows="3"
                                                  placeholder="Here's an idea for a note..."
                                                  class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            <?=
	                                            $note['body'] ?>
                                        </textarea>
                                    </div>

									<?php
										if ( isset( $errors['body'] ) ) : ?>
                                            <p class="text-red-500 mt-2 text-sm"><?= $errors['body'] ?></p>
										<?php
										endif; ?>

                                </div>
                            </div>
                        </div>
                        <div class=" bg-gray-50 text-right px-4 py-4 sm:px-8 flex gap-x-2 justify-end">
                            <a href="/note?id=<?= $note['id'] ?>"
                               class="rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
<?php
	require base_path( 'views/partials/footer.php' ) ?>