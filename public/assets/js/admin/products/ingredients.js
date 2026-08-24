const sel = {
    addBtn: 'ingredients-add',
    select: 'ingredients-select',
    list: 'ingredients-list',
    item: '.ingredient-row',
    removeBtn: '.ingredient-delete'
}

const template = `
    <input type="hidden" name="ingredients[__INDEX__][id]" value="__ID__" />
    <span class="input-group-text">🧂 __NAME__</span>
    <input type="number" name="ingredients[__INDEX__][amount]" class="form-control" min="0"
           step="1">
    <button class="btn btn-outline-danger ingredient-delete"><i class="fa-solid fa-minus"></i></button>
`

function popIn(row) {
    row.animate(
        [
            {transform: 'translateY(-12px) scale(.92)', opacity: 0},
            {transform: 'translateY(0) scale(1)', opacity: 1}
        ],
        {duration: 320, easing: 'cubic-bezier(.34,1.56,.64,1)'}
    )
}

function popOut(row, onDone) {
    row.style.overflow = 'hidden'
    const anim = row.animate(
        [
            {transform: 'scale(1)', opacity: 1, maxHeight: '80px'},
            {transform: 'scale(.9)', opacity: 0, maxHeight: '0px', marginBottom: '0px'}
        ],
        {duration: 220, easing: 'ease-in'}
    )
    anim.onfinish = onDone
}

function shake(el) {
    el.animate(
        [
            {transform: 'translateX(0)'},
            {transform: 'translateX(-6px)'},
            {transform: 'translateX(6px)'},
            {transform: 'translateX(-4px)'},
            {transform: 'translateX(4px)'},
            {transform: 'translateX(0)'}
        ],
        {duration: 350, easing: 'ease-in-out'}
    )
}

function celebrateAddBtn(btn) {
    const icon = btn.querySelector('i')
    const original = icon.className

    icon.className = 'fa-solid fa-check'
    btn.animate(
        [{transform: 'scale(1)'}, {transform: 'scale(1.3) rotate(15deg)'}, {transform: 'scale(1)'}],
        {duration: 300, easing: 'ease-out'}
    )
    setTimeout(() => {
        icon.className = original
    }, 400)
}

function attachRemoveHandler(row, selectOption) {
    row.querySelector(sel.removeBtn).addEventListener('click', (e) => {
        e.preventDefault()
        popOut(row, () => {
            row.remove()
            if (selectOption) selectOption.disabled = false
        })
    })
}

document.querySelectorAll(sel.item)
    .forEach((row) => {
        const itemId = row.querySelector('input[type="hidden"]').value
        const selectOption = document.querySelector(`#${sel.select} option[value="${itemId}"]`)
        attachRemoveHandler(row, selectOption)
    })


document.getElementById(sel.addBtn)
    .addEventListener('click', (e) => {
        e.preventDefault()

        const select = document.getElementById(sel.select)
        const selectedValues = select.selectedOptions
        const addBtn = document.getElementById(sel.addBtn)
        let index = parseInt(addBtn.getAttribute('data-key') ?? 0)

        if (selectedValues.length < 1) return

        const selectedItem = selectedValues[0]

        const name = selectedItem.text
        const id = selectedItem.value

        const rowWrapper = document.createElement('div')

        rowWrapper.classList = 'ingredient-row input-group mb-3'
        rowWrapper.innerHTML = template
            .replaceAll('__INDEX__', `${index}`)
            .replaceAll('__NAME__', name)
            .replaceAll('__ID__', id)

        attachRemoveHandler(rowWrapper, selectedItem)

        selectedItem.disabled = true
        document.getElementById(sel.list).appendChild(rowWrapper)
        popIn(rowWrapper)
        celebrateAddBtn(addBtn)

        select.value = ''
        addBtn.setAttribute('data-key', `${++index}`)
    })
