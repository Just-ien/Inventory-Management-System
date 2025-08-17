class Message{

    #receiver;
    #content;
    #sender;

    constructor(receiver, content, sender){
        this.#receiver = receiver;
        this.#content = content;
        this.#sender = sender;
    }

    get receiver(){
        return this.#receiver;
    }
    set receiver(receiver){
        this.#receiver = receiver;
    }

    get content(){
        return this.#content;
    }
    set content(content){
        this.#content = content;
    }

    get sender(){
        return this.#sender;
    }
    set sender(sender){
        this.#sender = sender;
    }

}