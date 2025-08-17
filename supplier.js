class Supplier{
    #uid;
    #name;
    #email;
    #password;
    #role;

    constructor(name, email, password, role){
        this.#name = name;
        this.#email = email;
        this.#password = password;
        this.#role = role;
    }

    //setters and getters
    get uid(){
        return this.#uid;
    }
    set uid(newId){
        this.#uid = newId;
    }

    get name(){
        return this.#name;
    }
    set name(name){
        this.#name = name;
    }

    get email(){
        return this.#email;
    }
    set email(email){
        this.#email = email;
    }

    get password(){
        return this.#password;
    }
    set password(password){
        this.#password = password;
    }

    get role(){
        return this.#role;
    }
    set role(role){
        this.#role = role;
    }
    
    //JSON format
    toJSON(){
        return {
            name: this.#name,
            email: this.#email,
            password: this.#password,
            role: this.#role
        }
    }
}