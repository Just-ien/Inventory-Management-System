class Product{

    name;
    supplier;
    price;
    quantity;
    dateAdded;


    constructor(name, supplier, price, quantity, dateAdded){
        this.name = name;
        this.supplier = supplier;
        this.price = price;
        this.quantity = quantity;
        this.dateAdded = dateAdded;
    }

    // get name(){
    //     return this.#name;
    // }
    // set name(name){
    //     this.#name = name;
    // }

    // get supplier(){
    //     return this.#supplier;
    // }
    // set supplier(supplier){
    //     this.#supplier = supplier;
    // }

    // get price(){
    //     return this.#price;
    // }
    // set price(price){
    //     this.#price = price;
    // }

    // get quantity(){
    //     return this.#quantity;
    // }
    // set quantity(quantity){
    //     this.#quantity = quantity;
    // }

    // get dateAdded(){
    //     return this.#dateAdded;
    // }
    // set dateAdded(date){
    //     this.#dateAdded = date;
    // }

    toJSON(){
        return {

            name: this.name,
            supplier: this.supplier,
            price: this.price,
            quantity: this.quantity,
            dateAdded: this.dateAdded
        }
    }


}