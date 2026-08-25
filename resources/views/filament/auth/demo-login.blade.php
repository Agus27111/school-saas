<div class="flex flex-col gap-2 p-4 border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-800">
    <p class="text-sm text-center text-gray-600 dark:text-gray-400">Demo Login</p>
    <div class="grid grid-cols-3 gap-2">
        <button wire:click="mountAction('demoLogin', {role: 'manager'})" class="px-2 py-1 text-xs text-white bg-amber-600 rounded hover:bg-amber-500">Manager</button>
        <button wire:click="mountAction('demoLogin', {role: 'teacher'})" class="px-2 py-1 text-xs text-white bg-green-600 rounded hover:bg-green-500">Teacher</button>
        <button wire:click="mountAction('demoLogin', {role: 'student'})" class="px-2 py-1 text-xs text-white bg-blue-600 rounded hover:bg-blue-500">Student</button>
    </div>
</div>
