<div class="max-w-4xl mx-auto p-6">

    <h2 class="text-2xl font-bold mb-4">Créer un Wallet</h2>

    <form action="/wallet/create" method="POST" class="space-y-3 mb-10">

        <input
            type="text"
            name="nom"
            placeholder="Nom"
            class="w-full border border-gray-300 rounded p-2"
            required>

        <input
            type="text"
            name="prenom"
            placeholder="Prénom"
            class="w-full border border-gray-300 rounded p-2"
            required>

        <input
            type="text"
            name="telephone"
            placeholder="Téléphone"
            class="w-full border border-gray-300 rounded p-2"
            required>

        <input
            type="text"
            name="code"
            placeholder="Code"
            class="w-full border border-gray-300 rounded p-2"
            required>

        <input
            type="number"
            name="solde"
            placeholder="Solde initial"
            min="0"
            class="w-full border border-gray-300 rounded p-2"
            required>

        <button
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded">
            Créer
        </button>

    </form>

    <hr class="my-8">

    <h2 class="text-2xl font-bold mb-4">Faire un Dépôt</h2>

    <form action="/wallet/depot" method="POST" class="space-y-3 mb-10">

        <input
            type="text"
            name="telephone"
            placeholder="Téléphone"
            class="w-full border border-gray-300 rounded p-2"
            required>

        <input
            type="number"
            name="montant"
            placeholder="Montant"
            min="1"
            class="w-full border border-gray-300 rounded p-2"
            required>

        <button
            type="submit"
            class="bg-green-600 text-white px-4 py-2 rounded">
            Dépôt
        </button>

    </form>

    <hr class="my-8">

    <h2 class="text-2xl font-bold mb-4">Faire un Retrait</h2>

    <form action="/wallet/retrait" method="POST" class="space-y-3 mb-10">

        <input
            type="text"
            name="telephone"
            placeholder="Téléphone"
            class="w-full border border-gray-300 rounded p-2"
            required>

        <input
            type="number"
            name="montant"
            placeholder="Montant"
            min="1"
            class="w-full border border-gray-300 rounded p-2"
            required>

        <button
            type="submit"
            class="bg-red-600 text-white px-4 py-2 rounded">
            Retrait
        </button>

    </form>
<h2 class="text-2xl font-bold mb-4">
    Liste des Transactions
</h2>

<div class="overflow-x-auto">
    <table class="w-full border border-gray-300">

        <thead>
            <tr class="bg-gray-100">
                <th class="border p-2">Code</th>
                <th class="border p-2">Montant</th>
                <th class="border p-2">Date</th>
                <th class="border p-2">Type</th>
            </tr>
        </thead>

        <tbody>

            <?php if(isset($transactions) && !empty($transactions)): ?>

                <?php foreach($transactions as $transaction): ?>

                    <tr>

                        <td class="border p-2">
                            <?= $transaction->getCode() ?>
                        </td>

                        <td class="border p-2">
                            <?= $transaction->getMontant() ?>
                        </td>

                        <td class="border p-2">
                            <?= $transaction->getDateHeure() ?>
                        </td>

                        <td class="border p-2">
                            <?= $transaction->getType() ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4" class="border p-4 text-center">
                        Aucune transaction trouvée
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>
</div>
</div>